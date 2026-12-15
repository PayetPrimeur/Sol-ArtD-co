<?php
require_admin();
$labels = [
    'phone'  => ['Téléphone', 'tel', '07 43 32 54 31'],
    'email'  => ['E-mail de contact', 'email', 'contact@exemple.fr'],
    'street' => ['Adresse (rue)', 'text', '12 rue des Artisans'],
    'zip'    => ['Code postal', 'text', '33000'],
    'city'   => ['Ville', 'text', 'Bordeaux'],
    'area'   => ['Zone d’intervention', 'text', 'Bordeaux et toute la Gironde'],
];
$errors = [];
$hours = opening_hours();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $vals = [];
    foreach ($labels as $k => [$label, $type]) {
        $v = trim(preg_replace('/\s+/u', ' ', (string)($_POST[$k] ?? '')) ?? '');
        if (mb_strlen($v) > 120) $errors[$k] = 'Trop long (120 caractères maximum).';
        if ($k === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $errors[$k] = 'Adresse e-mail non valide.';
        if ($k === 'phone' && $v !== '' && !preg_match('/^[0-9 +().-]{6,25}$/', $v)) $errors[$k] = 'Numéro de téléphone non valide.';
        $vals[$k] = $v;
    }
    $h = [];
    for ($i = 0; $i < 7; $i++) {
        $closed = !empty($_POST['closed'][$i]);
        $o = (string)($_POST['open'][$i] ?? ''); $c = (string)($_POST['close'][$i] ?? '');
        if ($closed) { $h[] = ['', '']; continue; }
        if (!preg_match('/^\d{2}:\d{2}$/', $o) || !preg_match('/^\d{2}:\d{2}$/', $c) || $o >= $c) { $errors['hours'] = 'Vérifiez les horaires : l’heure d’ouverture doit être avant l’heure de fermeture (ou cochez « Fermé »).'; }
        $h[] = [$o, $c];
    }
    if (!$errors) {
        foreach ($vals as $k => $v) {
            if ($v === '') site_text_reset('info.' . $k); else site_text_save('info.' . $k, $v, '');
        }
        site_text_save('info.hours', (string)json_encode($h), '');
        flash('Coordonnées enregistrées : elles sont à jour sur tout le site.');
        redirect('/admin/coordonnees.php');
    }
    $hours = [];
    foreach ($h as $i => [$o, $c]) $hours[] = ['', $o !== '' ? 'x' : '', '', $o, $c];
}

$cur = [];
foreach ($labels as $k => $x) $cur[$k] = (string)($_POST[$k] ?? site($k));
admin_render('info', ['labels' => $labels, 'cur' => $cur, 'hours' => $hours, 'errors' => $errors, 'flash' => flash_pull()], 'Coordonnées');
