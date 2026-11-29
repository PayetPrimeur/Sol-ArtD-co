<?php
require_admin();
$nets = social_networks();
$errors = [];
$old = [];
$cur = [];
foreach ($nets as $k => $n) $cur[$k] = trim((string)(site_texts_map()['social.' . $k]['fr'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $todo = [];
    foreach ($nets as $k => $n) {
        $u = trim((string)($_POST['url'][$k] ?? ''));
        $old[$k] = $u;
        if ($u !== '' && !preg_match('#^https?://#i', $u)) $u = 'https://' . $u;
        if ($u !== '' && !social_url_ok($k, $u)) {
            $errors[$k] = 'Lien non valide : il doit commencer par https:// et pointer vers ' . $n['label'] . ' (' . $n['hosts'][0] . ').';
            continue;
        }
        $todo[$k] = $u;
    }
    if (!$errors) {
        foreach ($todo as $k => $u) {
            if ($u === $cur[$k]) continue;
            if ($u === '') site_text_reset('social.' . $k); else site_text_save('social.' . $k, $u, '');
        }
        flash('Réseaux sociaux enregistrés.');
        redirect('/admin/reseaux.php');
    }
}

admin_render('social', ['nets' => $nets, 'cur' => $cur, 'old' => $old, 'errors' => $errors, 'flash' => flash_pull()], 'Réseaux sociaux');
