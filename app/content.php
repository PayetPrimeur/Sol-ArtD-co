<?php
declare(strict_types=1);

function content_sections(): array
{
    static $s = null;
    if ($s === null) {
        $s = require APP_DIR . '/data/pages.php';
        foreach ($s as $k => $sec) $s[$k]['fields'] = array_filter($sec['fields'], fn($d) => empty($d['off']));
    }
    return $s;
}

function content_defs(): array
{
    static $flat = null;
    if ($flat === null) {
        $flat = [];
        foreach (content_sections() as $sec) foreach ($sec['fields'] as $slot => $d) $flat[$slot] = $d;
    }
    return $flat;
}

function content_rows(bool $reload = false): array
{
    static $rows = null;
    if ($rows === null || $reload) {
        $rows = [];
        try {
            foreach (db()->query('SELECT slot, fr, en, validated FROM site_texts') as $r) $rows[$r['slot']] = $r;
        } catch (Throwable) {
            $rows = [];
        }
        if (edit_mode()) {
            // Mode édition : les brouillons remplacent le texte publié (null = texte d'origine)
            foreach (drafts()['text'] as $slot => $v) {
                if ($v === null) unset($rows[$slot]);
                else $rows[$slot] = ['slot' => $slot, 'fr' => $v, 'en' => (string)($rows[$slot]['en'] ?? ''), 'validated' => 1];
            }
        }
    }
    return $rows;
}

function content_raw(string $slot, ?string $lang = null): string
{
    $lang ??= lang();
    $d = content_defs()[$slot] ?? null;
    $r = content_rows()[$slot] ?? null;
    $fr = $r !== null ? (string)$r['fr'] : (string)($d['fr'] ?? '');
    if ($lang === 'fr' || ($d['type'] ?? '') === 'bool') return $fr;
    $en = $r !== null ? (string)$r['en'] : (string)($d['en'] ?? '');
    return $en !== '' ? $en : $fr;
}

function content_pending(string $slot): ?string
{
    $d = content_defs()[$slot] ?? null;
    if (!$d || empty($d['check'])) return null;
    $r = content_rows()[$slot] ?? null;
    return $r !== null && (int)$r['validated'] === 1 ? null : (string)$d['check'];
}

function c(string $slot): string
{
    $v = trim(content_raw($slot));
    if ($v === '') return '';
    if (content_pending($slot) !== null && is_production() && !edit_mode()) return '';
    return $v;
}

function c_on(string $slot): bool
{
    return c($slot) === '1';
}

function c_inline(string $s): string
{
    $h = htmlspecialchars($s, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $h = preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', $h) ?? $h;
    return preg_replace('/\*([^*\n]+)\*/u', '<em>$1</em>', $h) ?? $h;
}

function c_attrs(string $slot, array $attrs): string
{
    if (edit_mode() && ($d = content_defs()[$slot] ?? null) !== null && $d['type'] !== 'bool') {
        edit_registry('text', $slot, ['label' => $d['label'], 'type' => $d['type'], 'max' => (int)$d['max'], 'default' => (string)$d['fr']]);
        $attrs['data-edit'] = $slot;
        $attrs['data-type'] = $d['type'];
    }
    if (show_notes() && ($why = content_pending($slot)) !== null) {
        $attrs['class'] = trim(($attrs['class'] ?? '') . ' is-pending');
        $attrs['data-check'] = t('À valider : ', 'To be validated: ') . $why;
    }
    $a = '';
    foreach ($attrs as $k => $v) $a .= ' ' . $k . '="' . e((string)$v) . '"';
    return $a;
}

function cx(string $tag, string $slot, array $attrs = []): string
{
    if (edit_mode()) $attrs['data-render'] = 'inline';
    $v = c($slot);
    if ($v === '') return edit_mode() ? '<' . $tag . c_attrs($slot, ['class' => trim(($attrs['class'] ?? '') . ' edit-empty')] + $attrs) . '></' . $tag . '>' : '';
    return '<' . $tag . c_attrs($slot, $attrs) . '>' . c_inline($v) . '</' . $tag . '>';
}

function cp(string $slot, array $attrs = []): string
{
    if (edit_mode()) $attrs['data-render'] = 'block';
    $v = c($slot);
    if ($v === '') return edit_mode() ? '<div' . c_attrs($slot, ['class' => trim(($attrs['class'] ?? 'prose') . ' edit-empty')] + $attrs) . '></div>' : '';
    $html = '';
    foreach (preg_split('/\R{2,}/', $v) ?: [] as $para) {
        $para = trim($para);
        if ($para !== '') $html .= '<p>' . nl2br(c_inline($para), false) . '</p>';
    }
    return '<div' . c_attrs($slot, $attrs + ['class' => 'prose']) . '>' . $html . '</div>';
}

function c_lines(string $slot): array
{
    $v = c($slot);
    if ($v === '') return [];
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $v) ?: []), fn($l) => $l !== ''));
}

function c_pairs(string $slot): array
{
    $out = [];
    foreach (c_lines($slot) as $l) {
        $p = array_map('trim', explode('|', $l, 2));
        $out[] = [$p[0], $p[1] ?? ''];
    }
    return $out;
}

function c_faq(string $slot): array
{
    $v = c($slot);
    if ($v === '') return [];
    $out = [];
    foreach (preg_split('/\R{2,}/', trim($v)) ?: [] as $block) {
        $lines = preg_split('/\R/', trim($block)) ?: [];
        $q = trim((string)array_shift($lines));
        $a = trim(implode("\n", $lines));
        if ($q !== '' && $a !== '') $out[] = [$q, $a];
    }
    return $out;
}

function c_wrap_attrs(string $slot, string $class = ''): string
{
    return c_attrs($slot, $class !== '' ? ['class' => $class] : []);
}

function content_save(string $slot, string $fr, string $en, bool $validated): void
{
    $pdo = db();
    $pdo->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_texts (slot, fr, en, validated, updated_at) VALUES (?, ?, ?, ?, ?)')
        ->execute([$slot, $fr, $en, $validated ? 1 : 0, now()]);
}

function content_reset(string $slot): void
{
    db()->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
}

function content_pending_count(): int
{
    $n = 0;
    foreach (array_keys(content_defs()) as $slot) if (content_pending($slot) !== null && trim(content_raw($slot, 'fr')) !== '') $n++;
    return $n;
}

function content_section_url(string $key): string
{
    return isset(routes()[$key]) ? url($key, [], 'fr') : '/';
}
