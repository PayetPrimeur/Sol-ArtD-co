<?php
declare(strict_types=1);

/*
 * Éditeur visuel : la cliente modifie textes et photos directement sur le site.
 * - Les modifications sont d'abord enregistrées en brouillon (table site_drafts),
 *   visibles seulement en mode édition (/?edit=1, administrateur connecté).
 * - « Publier » les applique au site (site_texts / site_files) et garde l'état
 *   précédent dans l'historique (site_history) pour pouvoir revenir en arrière.
 */

const EDIT_LINE_MAX = 300;
const EDIT_TEXT_MAX = 2000;

function edit_mode(): bool
{
    static $on = null;
    if ($on === null) $on = isset($_GET['edit']) && is_logged_in();
    return $on;
}

/* ---------- Brouillons ---------- */

function drafts(bool $reload = false): array
{
    static $d = null;
    if ($d === null || $reload) {
        $d = ['text' => [], 'media' => []];
        try {
            foreach (db()->query('SELECT kind, slot, value FROM site_drafts') as $r) {
                if (isset($d[$r['kind']])) $d[$r['kind']][$r['slot']] = $r['value'];
            }
        } catch (Throwable) {
        }
    }
    return $d;
}

function draft_set(string $kind, string $slot, ?string $value): void
{
    $pdo = db();
    $pdo->prepare('DELETE FROM site_drafts WHERE kind = ? AND slot = ?')->execute([$kind, $slot]);
    $pdo->prepare('INSERT INTO site_drafts (kind, slot, value, updated_at) VALUES (?, ?, ?, ?)')->execute([$kind, $slot, $value, now()]);
    drafts(true);
}

function draft_clear(string $kind, string $slot): void
{
    $old = drafts()[$kind][$slot] ?? null;
    db()->prepare('DELETE FROM site_drafts WHERE kind = ? AND slot = ?')->execute([$kind, $slot]);
    if ($kind === 'media' && $old !== null && !media_file_in_use($old)) media_delete_file($old);
    drafts(true);
}

function drafts_count(): int
{
    $d = drafts();
    return count($d['text']) + count($d['media']);
}

/** Fichier encore utilisé par le site publié ou par l'historique ? (on ne le supprime pas) */
function media_file_in_use(string $file): bool
{
    if (in_array($file, media_map_published(), true)) return true;
    try {
        $st = db()->prepare('SELECT COUNT(*) FROM site_history WHERE items LIKE ?');
        $st->execute(['%' . $file . '%']);
        return (int)$st->fetchColumn() > 0;
    } catch (Throwable) {
        return false;
    }
}

function media_map_published(): array
{
    $m = [];
    try {
        foreach (db()->query('SELECT slot, file FROM site_files') as $r) $m[$r['slot']] = (string)$r['file'];
    } catch (Throwable) {
    }
    return $m;
}

function texts_published(): array
{
    $m = [];
    try {
        foreach (db()->query('SELECT slot, fr, en, validated FROM site_texts') as $r) $m[$r['slot']] = $r;
    } catch (Throwable) {
    }
    return $m;
}

/* ---------- Publication et historique ---------- */

function drafts_publish(): int
{
    $d = drafts(true);
    if (!$d['text'] && !$d['media']) return 0;
    $pdo = db();
    $texts = texts_published();
    $files = media_map_published();
    $items = [];
    $pdo->beginTransaction();
    try {
        foreach ($d['text'] as $slot => $value) {
            $before = isset($texts[$slot]) ? (string)$texts[$slot]['fr'] : null;
            $pdo->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
            if ($value !== null) {
                $pdo->prepare('INSERT INTO site_texts (slot, fr, en, validated, updated_at) VALUES (?, ?, ?, 1, ?)')
                    ->execute([$slot, $value, (string)($texts[$slot]['en'] ?? ''), now()]);
            }
            $items[] = ['kind' => 'text', 'slot' => $slot, 'before' => $before, 'after' => $value];
        }
        foreach ($d['media'] as $slot => $value) {
            $before = $files[$slot] ?? null;
            $pdo->prepare('DELETE FROM site_files WHERE slot = ?')->execute([$slot]);
            if ($value !== null) {
                $pdo->prepare('INSERT INTO site_files (slot, file, updated_at) VALUES (?, ?, ?)')->execute([$slot, $value, now()]);
            }
            $items[] = ['kind' => 'media', 'slot' => $slot, 'before' => $before, 'after' => $value];
        }
        $pdo->prepare('INSERT INTO site_history (created_at, items) VALUES (?, ?)')
            ->execute([now(), json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        $pdo->exec('DELETE FROM site_drafts');
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    drafts(true);
    content_rows(true);
    media_map(true);
    return count($items);
}

function drafts_discard(): void
{
    foreach (drafts(true)['media'] as $slot => $file) {
        db()->prepare('DELETE FROM site_drafts WHERE kind = ? AND slot = ?')->execute(['media', $slot]);
        if ($file !== null && !media_file_in_use($file)) media_delete_file($file);
    }
    db()->exec('DELETE FROM site_drafts');
    drafts(true);
}

function history_list(int $limit = 30): array
{
    $out = [];
    try {
        $st = db()->query('SELECT id, created_at, items FROM site_history ORDER BY id DESC LIMIT ' . $limit);
        foreach ($st as $r) {
            $items = json_decode((string)$r['items'], true) ?: [];
            $labels = [];
            foreach ($items as $it) $labels[] = edit_slot_label((string)$it['kind'], (string)$it['slot']);
            $out[] = ['id' => (int)$r['id'], 'date' => (string)$r['created_at'], 'count' => count($items), 'labels' => array_values(array_unique($labels))];
        }
    } catch (Throwable) {
    }
    return $out;
}

/** Remet en brouillon l'état d'avant une publication (la cliente vérifie puis republie). */
function history_restore(int $id): int
{
    $st = db()->prepare('SELECT items FROM site_history WHERE id = ?');
    $st->execute([$id]);
    $items = json_decode((string)$st->fetchColumn(), true) ?: [];
    foreach ($items as $it) {
        $kind = (string)$it['kind'];
        if (!in_array($kind, ['text', 'media'], true)) continue;
        draft_set($kind, (string)$it['slot'], $it['before'] === null ? null : (string)$it['before']);
    }
    return count($items);
}

/* ---------- Champs affichés sur la page (pour l'éditeur) ---------- */

function edit_registry(?string $kind = null, ?string $slot = null, ?array $info = null): array
{
    static $reg = ['text' => [], 'media' => []];
    if ($kind !== null && $slot !== null && $info !== null && !isset($reg[$kind][$slot])) $reg[$kind][$slot] = $info;
    return $reg;
}

/** Libellé lisible pour la cliente (sans les consignes techniques entre parenthèses). */
function edit_label(string $l): string
{
    return trim(preg_replace('/\s*\((?:[^()]|\([^()]*\))*\)\s*$/u', '', $l) ?? $l);
}

function edit_text_def(string $slot): ?array
{
    $d = content_defs()[$slot] ?? null;
    if ($d !== null) return ['label' => edit_label((string)$d['label']), 'type' => (string)$d['type'], 'max' => (int)$d['max'], 'default' => (string)$d['fr']];
    return edit_registry()['text'][$slot] ?? null;
}

function edit_slot_label(string $kind, string $slot): string
{
    if ($kind === 'media') return (string)(media_slots()[$slot][1] ?? $slot);
    $d = content_defs()[$slot] ?? null;
    if ($d) return edit_label((string)$d['label']);
    return 'Texte';
}

/** Un emplacement de texte « libre » (titres de section, accroches…) : texte par défaut dans le gabarit, modifiable dans l'éditeur. */
function edit_free_slot_ok(string $slot): bool
{
    return (bool)preg_match('/^[a-z0-9-]+(\.[a-z0-9_-]+)+$/', $slot) && strlen($slot) <= 80
        && !preg_match('/^(info|social)\./', $slot);
}

/** Texte modifiable directement dans l'éditeur. */
function ce(string $slot, string $default, string $tag = 'span', array $attrs = [], string $type = 'line'): string
{
    $rows = content_rows();
    $v = isset($rows[$slot]) ? trim((string)$rows[$slot]['fr']) : $default;
    if (edit_mode()) {
        edit_registry('text', $slot, ['label' => $attrs['data-label'] ?? 'Texte', 'type' => $type, 'max' => $type === 'line' ? EDIT_LINE_MAX : EDIT_TEXT_MAX, 'default' => $default]);
        unset($attrs['data-label']);
        $attrs += ['data-edit' => $slot, 'data-type' => $type, 'data-render' => $type === 'text' ? 'block' : 'inline'];
        if ($v === '') { $attrs['class'] = trim(($attrs['class'] ?? '') . ' edit-empty'); }
    } else {
        unset($attrs['data-label']);
        if ($v === '') return '';
    }
    $a = '';
    foreach ($attrs as $k => $x) $a .= ' ' . $k . '="' . e((string)$x) . '"';
    $html = $type === 'text' ? content_paragraphs($v) : c_inline($v);
    return '<' . $tag . $a . '>' . $html . '</' . $tag . '>';
}

function content_paragraphs(string $v): string
{
    $html = '';
    foreach (preg_split('/\R{2,}/', $v) ?: [] as $para) {
        $para = trim($para);
        if ($para !== '') $html .= '<p>' . nl2br(c_inline($para), false) . '</p>';
    }
    return $html;
}

/** Données envoyées à l'éditeur (bloc JSON en bas de page). */
function edit_payload(): array
{
    $reg = edit_registry();
    $rows = content_rows();
    $pub = texts_published();
    $d = drafts();
    $texts = [];
    foreach ($reg['text'] as $slot => $info) {
        $def = edit_text_def($slot) ?? $info;
        $texts[$slot] = [
            'label'   => $def['label'],
            'type'    => $def['type'],
            'max'     => $def['max'],
            'value'   => isset($rows[$slot]) ? (string)$rows[$slot]['fr'] : (string)$def['default'],
            'default' => (string)$def['default'],
            'custom'  => isset($pub[$slot]) || (array_key_exists($slot, $d['text']) && $d['text'][$slot] !== null),
            'draft'   => array_key_exists($slot, $d['text']),
            'pending' => content_pending($slot) !== null && !array_key_exists($slot, $d['text']),
        ];
    }
    $media = [];
    $map = media_map();
    foreach ($reg['media'] as $slot => $info) {
        $media[$slot] = $info + [
            'label'  => (string)(media_slots()[$slot][1] ?? 'Photo'),
            'group'  => (string)(media_slots()[$slot][0] ?? ''),
            'custom' => isset($map[$slot]),
            'draft'  => array_key_exists($slot, $d['media']),
        ];
    }
    $pages = [['Accueil', url('home')]];
    foreach (services() as $k => $s) $pages[] = [$s['name'], url($k)];
    $pages[] = ['Nos réalisations', url('realisations')];
    $pages[] = ['Contact', url('contact')];
    return [
        'api' => '/admin/editeur.php', 'csrf' => csrf_token(),
        'drafts' => drafts_count(), 'texts' => $texts, 'media' => $media,
        'pages' => $pages, 'history' => history_list(),
    ];
}
