<?php
require_admin();
$slots = media_slots();
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $slot = (string)($_POST['slot'] ?? '');
    if (!isset($slots[$slot])) redirect('/admin/photos.php');
    $kind = $slots[$slot][2];
    if (($_POST['do'] ?? '') === 'delete') {
        media_reset($slot);
        flash('Fichier retiré.');
    } else {
        $f = $_FILES['file'] ?? null;
        if (!$f || !is_array($f) || is_array($f['tmp_name'])) {
            flash('Aucun fichier reçu.');
        } else {
            [$name, $e] = $kind === 'pdf' ? pdf_process((string)$f['tmp_name'], (int)$f['error']) : image_process((string)$f['tmp_name'], (int)$f['error'], (string)$f['name'], $kind === 'cutout');
            if ($name === null) flash('Erreur : ' . $e);
            else { media_set($slot, $name); flash('Fichier enregistré.'); }
        }
    }
    redirect('/admin/photos.php#m-' . $slot);
}

$groups = [];
foreach ($slots as $slot => [$group, $label, $kind]) $groups[$group][$slot] = [$label, $kind];
admin_render('media', ['groups' => $groups, 'map' => media_map(true), 'flash' => flash_pull()], 'Photos et fichiers');
