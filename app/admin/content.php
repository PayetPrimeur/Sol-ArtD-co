<?php
require_admin();
$sections = content_sections();
$key = (string)($_GET['s'] ?? '');
$pendingView = isset($_GET['a-valider']);
if (!$pendingView && !isset($sections[$key])) $key = array_key_first($sections);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$pendingView) {
    csrf_check();
    $fields = $sections[$key]['fields'];
    $rows = content_rows(true);
    $todo = [];
    foreach ($fields as $slot => $d) {
        $id = str_replace('.', '_', $slot);
        if (!empty($_POST['reset'][$id])) { $todo[$slot] = null; continue; }
        $type = $d['type'];
        if ($type === 'bool') {
            $fr = !empty($_POST['fr'][$id]) ? '1' : '0';
            $en = '';
        } else {
            $fr = str_replace("\r\n", "\n", trim((string)($_POST['fr'][$id] ?? '')));
            $en = ($d['lang'] ?? 'both') === 'both' && english_enabled() ? str_replace("\r\n", "\n", trim((string)($_POST['en'][$id] ?? ''))) : '';
            if ($type === 'line') { $fr = preg_replace('/\s+/u', ' ', $fr); $en = preg_replace('/\s+/u', ' ', (string)$en); }
            foreach (['fr' => $fr, 'en' => $en] as $l => $v) {
                if (mb_strlen((string)$v) > $d['max']) $errors[$slot] = 'Texte trop long (' . mb_strlen((string)$v) . ' caractères pour ' . $d['max'] . ' au maximum, ' . strtoupper($l) . ').';
            }
        }
        $validated = !empty($d['check']) && !empty($_POST['ok'][$id]);
        $same = $fr === (string)$d['fr'] && (string)$en === (string)($type === 'bool' ? '' : $d['en']);
        $wasValidated = (int)($rows[$slot]['validated'] ?? 0) === 1;
        if ($same && !$validated) { if (isset($rows[$slot])) $todo[$slot] = null; continue; }
        if (isset($rows[$slot]) && (string)$rows[$slot]['fr'] === $fr && (string)$rows[$slot]['en'] === (string)$en && $wasValidated === $validated) continue;
        $todo[$slot] = [$fr, (string)$en, $validated];
    }
    if (!$errors) {
        foreach ($todo as $slot => $v) {
            if ($v === null) content_reset($slot); else content_save($slot, $v[0], $v[1], $v[2]);
        }
        flash('Modifications enregistrées.');
        redirect('/admin/contenu.php?s=' . rawurlencode($key));
    }
}

$pending = [];
if ($pendingView) {
    foreach ($sections as $sk => $sec) foreach ($sec['fields'] as $slot => $d) {
        if (($why = content_pending($slot)) !== null && trim(content_raw($slot, 'fr')) !== '') $pending[] = [$sk, $sec['label'], $d['label'], $why];
    }
}
admin_render('content', [
    'sections' => $sections, 'key' => $key, 'pendingView' => $pendingView, 'pending' => $pending,
    'errors' => $errors, 'flash' => flash_pull(), 'rows' => content_rows(true),
], $pendingView ? 'Contenus à valider' : 'Contenu · ' . ($sections[$key]['label'] ?? ''));
