<?php
// API de l'éditeur visuel (appelée en JavaScript depuis le site en mode édition).
header('Content-Type: application/json; charset=utf-8');

$out = static function (array $data, int $code = 200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (!is_logged_in()) $out(['ok' => false, 'error' => 'Votre session a expiré : reconnectez-vous à l’administration.'], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') $out(['ok' => false, 'error' => 'Méthode non autorisée.'], 405);
session_start_secure();
if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)($_POST['_csrf'] ?? ''))) {
    $out(['ok' => false, 'error' => 'La page a expiré : rechargez-la puis réessayez.'], 403);
}

$do = (string)($_POST['do'] ?? '');
$slot = (string)($_POST['slot'] ?? '');

switch ($do) {
    case 'text': {
        $def = content_defs()[$slot] ?? null;
        if ($def !== null) {
            if ($def['type'] === 'bool') $out(['ok' => false, 'error' => 'Champ non modifiable ici.'], 400);
            $type = (string)$def['type']; $max = (int)$def['max']; $default = (string)$def['fr'];
        } else {
            if (!edit_free_slot_ok($slot)) $out(['ok' => false, 'error' => 'Champ inconnu.'], 400);
            $type = ($_POST['type'] ?? '') === 'text' ? 'text' : 'line';
            $max = $type === 'line' ? EDIT_LINE_MAX : EDIT_TEXT_MAX;
            $default = null;
        }
        $v = str_replace(["\r\n", "\r", "\u{00A0}"], ["\n", "\n", ' '], (string)($_POST['value'] ?? ''));
        $v = preg_replace('/[ \t]+/u', ' ', $v) ?? $v;
        $v = preg_replace('/ *\n */u', "\n", $v) ?? $v;
        $v = preg_replace('/\n{3,}/u', "\n\n", $v) ?? $v;
        $v = trim($v);
        if ($type === 'line') $v = trim(preg_replace('/\s+/u', ' ', $v) ?? $v);
        if (mb_strlen($v) > $max) $out(['ok' => false, 'error' => 'Texte trop long : ' . mb_strlen($v) . ' caractères pour ' . $max . ' au maximum.'], 400);
        $pub = texts_published()[$slot] ?? null;
        $pending = $def !== null && !empty($def['check']) && !($pub !== null && (int)$pub['validated'] === 1);
        $published = $pub !== null ? (string)$pub['fr'] : $default;
        if ($published !== null && $v === $published && !$pending) draft_clear('text', $slot);
        else draft_set('text', $slot, $v);
        $out(['ok' => true, 'html' => c_inline($v), 'block' => content_paragraphs($v), 'value' => $v, 'drafts' => drafts_count(), 'empty' => $v === '']);
    }
    case 'text_reset': {
        if (!isset(content_defs()[$slot]) && !edit_free_slot_ok($slot)) $out(['ok' => false, 'error' => 'Champ inconnu.'], 400);
        if (isset(texts_published()[$slot])) draft_set('text', $slot, null); else draft_clear('text', $slot);
        $out(['ok' => true, 'drafts' => drafts_count()]);
    }
    case 'image': {
        $kind = media_slots()[$slot][2] ?? null;
        if ($kind === null || $kind === 'pdf') $out(['ok' => false, 'error' => 'Emplacement de photo inconnu.'], 400);
        $f = $_FILES['file'] ?? null;
        if (!$f || !is_array($f) || is_array($f['tmp_name'])) $out(['ok' => false, 'error' => 'Aucune photo reçue.'], 400);
        [$name, $err] = image_process((string)$f['tmp_name'], (int)$f['error'], (string)$f['name'], $kind === 'cutout');
        if ($name === null) $out(['ok' => false, 'error' => (string)$err], 400);
        $old = drafts()['media'][$slot] ?? null;
        draft_set('media', $slot, $name);
        if ($old !== null && !media_file_in_use($old)) media_delete_file($old);
        $out(['ok' => true, 'url' => image_url($name), 'thumb' => image_url($name, true), 'drafts' => drafts_count()]);
    }
    case 'image_reset': {
        if (!isset(media_slots()[$slot])) $out(['ok' => false, 'error' => 'Emplacement de photo inconnu.'], 400);
        $old = drafts()['media'][$slot] ?? null;
        if (isset(media_map_published()[$slot])) draft_set('media', $slot, null); else draft_clear('media', $slot);
        if ($old !== null && !media_file_in_use($old)) media_delete_file($old);
        $out(['ok' => true, 'drafts' => drafts_count()]);
    }
    case 'publish':
        $n = drafts_publish();
        $out(['ok' => true, 'published' => $n, 'drafts' => 0]);
    case 'discard':
        drafts_discard();
        $out(['ok' => true, 'drafts' => 0]);
    case 'restore':
        $n = history_restore((int)($_POST['id'] ?? 0));
        $out(['ok' => true, 'restored' => $n, 'drafts' => drafts_count()]);
    default:
        $out(['ok' => false, 'error' => 'Action inconnue.'], 400);
}
