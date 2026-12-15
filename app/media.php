<?php
declare(strict_types=1);

const PDF_MAX_BYTES = 10 * 1024 * 1024;

/**
 * Emplacements photo du site : [rubrique, description, type].
 * Une photo envoyée dans l'administration remplace la photo fournie avec le site (media_defaults()).
 */
function media_slots(): array
{
    return [
        'home-mosaique-1'   => ['Accueil', 'Mosaïque de la bannière — grande photo (escalier, terrasse…)', 'image'],
        'home-mosaique-2'   => ['Accueil', 'Mosaïque de la bannière — deuxième photo', 'image'],
        'home-methode'      => ['Accueil', 'Bloc « Notre méthode » (photo de chantier)', 'image'],
        'ba-interieur-avant' => ['Accueil', 'Avant / après n° 1 — photo AVANT (même cadrage que l’après)', 'image'],
        'ba-interieur-apres' => ['Accueil', 'Avant / après n° 1 — photo APRÈS', 'image'],
        'ba-exterieur-avant' => ['Accueil', 'Avant / après n° 2 — photo AVANT (même cadrage que l’après)', 'image'],
        'ba-exterieur-apres' => ['Accueil', 'Avant / après n° 2 — photo APRÈS', 'image'],
        'bandeau-fond'      => ['Toutes les pages', 'Grand fond du bandeau « Demander un devis »', 'image'],
        'moquette-hero'     => ['Moquette de pierre & résine', 'Grande photo d’en-tête de page', 'image'],
        'moquette-intro'    => ['Moquette de pierre & résine', 'Photo de présentation', 'image'],
        'moquette-allee'    => ['Moquette de pierre & résine', 'Exemple : allée de garage', 'image'],
        'moquette-piscine'  => ['Moquette de pierre & résine', 'Exemple : plage de piscine', 'image'],
        'moquette-avant'    => ['Moquette de pierre & résine', 'Avant / après — photo AVANT (même cadrage que l’après)', 'image'],
        'moquette-apres'    => ['Moquette de pierre & résine', 'Avant / après — photo APRÈS', 'image'],
        'carrelage-hero'    => ['Revêtements sols & murs', 'Grande photo d’en-tête de page', 'image'],
        'carrelage-intro'   => ['Revêtements sols & murs', 'Photo de présentation', 'image'],
        'dalle-hero'        => ['Aménagements extérieurs', 'Grande photo d’en-tête de page', 'image'],
        'dalle-intro'       => ['Aménagements extérieurs', 'Photo de présentation', 'image'],
        'maconnerie-hero'   => ['Travaux de maçonnerie', 'Grande photo d’en-tête de page', 'image'],
        'maconnerie-intro'  => ['Travaux de maçonnerie', 'Photo de présentation', 'image'],
        'realisations-hero' => ['Nos réalisations', 'Grande photo d’en-tête de page', 'image'],
        'contact-hero'      => ['Contact', 'Grande photo d’en-tête de page', 'image'],
        'real-renovation-1' => ['Réalisation : rénovation d’un séjour', 'Étape 1 — avant travaux', 'image'],
        'real-renovation-2' => ['Réalisation : rénovation d’un séjour', 'Étape 2 — ragréage', 'image'],
        'real-renovation-3' => ['Réalisation : rénovation d’un séjour', 'Étape 3 — pose du carrelage', 'image'],
        'real-renovation-4' => ['Réalisation : rénovation d’un séjour', 'Étape 4 — résultat', 'image'],
        'real-exterieur-1'  => ['Réalisation : dalle et mur de clôture', 'Étape 1 — préparation', 'image'],
        'real-exterieur-2'  => ['Réalisation : dalle et mur de clôture', 'Étape 2 — coulage', 'image'],
        'real-exterieur-3'  => ['Réalisation : dalle et mur de clôture', 'Étape 3 — dalle terminée', 'image'],
        'real-exterieur-4'  => ['Réalisation : dalle et mur de clôture', 'Étape 4 — montage du mur', 'image'],
        'real-exterieur-5'  => ['Réalisation : dalle et mur de clôture', 'Étape 5 — mur fini', 'image'],
        'real-escalier'     => ['Réalisation : escalier en moquette de pierre', 'Photo', 'image'],
        'real-terrasse'     => ['Réalisation : terrasse avec incrustation', 'Photo', 'image'],
    ];
}

/** Photos fournies avec le site (dossier www/assets/photos). */
function media_defaults(): array
{
    $p = static fn(string $n): string => '/assets/photos/' . $n . '.webp';
    return [
        'home-mosaique-1'   => $p('moquette-escalier'),
        'home-mosaique-2'   => $p('moquette-terrasse-vague'),
        'home-methode'      => $p('renovation-3-pose'),
        'bandeau-fond'      => $p('exterieur-5-mur-fini'),
        'ba-interieur-avant' => $p('ba-interieur-avant'),
        'ba-interieur-apres' => $p('ba-interieur-apres'),
        'ba-exterieur-avant' => $p('ba-exterieur-avant'),
        'ba-exterieur-apres' => $p('ba-exterieur-apres'),
        'moquette-hero'     => $p('moquette-allee-garage'),
        'moquette-intro'    => $p('moquette-escalier'),
        'moquette-allee'    => $p('moquette-allee-garage'),
        'moquette-piscine'  => $p('moquette-piscine'),
        'moquette-avant'    => $p('moquette-entree-avant'),
        'moquette-apres'    => $p('moquette-entree-apres'),
        'carrelage-hero'    => $p('renovation-4-resultat'),
        'carrelage-intro'   => $p('renovation-3-pose'),
        'dalle-hero'        => $p('exterieur-3-dalle'),
        'dalle-intro'       => $p('exterieur-1-preparation'),
        'maconnerie-hero'   => $p('exterieur-5-mur-fini'),
        'maconnerie-intro'  => $p('exterieur-4-mur'),
        'realisations-hero' => $p('renovation-4-resultat'),
        'contact-hero'      => $p('moquette-terrasse-vague'),
        'real-renovation-1' => $p('renovation-1-avant'),
        'real-renovation-2' => $p('renovation-2-ragreage'),
        'real-renovation-3' => $p('renovation-3-pose'),
        'real-renovation-4' => $p('renovation-4-resultat'),
        'real-exterieur-1'  => $p('exterieur-1-preparation'),
        'real-exterieur-2'  => $p('exterieur-2-coulage'),
        'real-exterieur-3'  => $p('exterieur-3-dalle'),
        'real-exterieur-4'  => $p('exterieur-4-mur'),
        'real-exterieur-5'  => $p('exterieur-5-mur-fini'),
        'real-escalier'     => $p('moquette-escalier'),
        'real-terrasse'     => $p('moquette-terrasse-vague'),
    ];
}

/**
 * Photos fournies qui sont des visuels d'illustration (images de synthèse) et non des chantiers réels :
 * elles sont signalées « Visuel d'illustration » tant que le client ne les a pas remplacées.
 */
function media_illustrations(): array
{
    return ['moquette-hero', 'moquette-allee', 'moquette-piscine', 'moquette-avant', 'moquette-apres'];
}

function media_is_illustration(string $slot): bool
{
    return (is_production() || show_notes()) && !isset(media_map()[$slot]) && in_array($slot, media_illustrations(), true);
}

function media_map(bool $reload = false): array
{
    static $map = null;
    if ($map === null || $reload) {
        $map = [];
        try {
            foreach (db()->query('SELECT slot, file FROM site_files') as $r) {
                if (image_name_ok((string)$r['file']) || pdf_name_ok((string)$r['file'])) $map[$r['slot']] = (string)$r['file'];
            }
        } catch (Throwable) {
            $map = [];
        }
        if (edit_mode()) {
            foreach (drafts()['media'] as $slot => $f) {
                if ($f === null) unset($map[$slot]);
                elseif (image_name_ok($f)) $map[$slot] = $f;
            }
        }
    }
    return $map;
}

function media_url(string $slot, bool $thumb = false): ?string
{
    if (edit_mode() && ($media_slots_kind = media_slots()[$slot][2] ?? null) !== null && $media_slots_kind !== 'pdf') {
        edit_registry('media', $slot, ['url' => media_url_raw($slot, false), 'thumb' => media_url_raw($slot, true)]);
    }
    return media_url_raw($slot, $thumb);
}

function media_url_raw(string $slot, bool $thumb = false): ?string
{
    $f = media_map()[$slot] ?? null;
    if ($f === null) {
        $d = media_defaults()[$slot] ?? null;
        if ($d === null) return null;
        if ($thumb) $d = substr($d, 0, -5) . '-t.webp';
        return is_file(WWW_DIR . $d) ? $d : null;
    }
    return image_name_ok($f) ? image_url($f, $thumb) : '/uploads/' . $f;
}

function media_set(string $slot, string $file): void
{
    $old = media_map(true)[$slot] ?? null;
    $pdo = db();
    $pdo->prepare('DELETE FROM site_files WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_files (slot, file, updated_at) VALUES (?, ?, ?)')->execute([$slot, $file, now()]);
    if ($old !== null) media_delete_file($old);
    media_map(true);
}

function media_reset(string $slot): void
{
    $old = media_map(true)[$slot] ?? null;
    db()->prepare('DELETE FROM site_files WHERE slot = ?')->execute([$slot]);
    if ($old !== null) media_delete_file($old);
    media_map(true);
}

function media_delete_file(string $f): void
{
    if (image_name_ok($f)) { image_delete_files($f); return; }
    if (pdf_name_ok($f)) @unlink(uploads_dir() . '/' . $f);
}

function pdf_name_ok(string $f): bool
{
    return (bool)preg_match('/^[a-f0-9]{24}\.pdf$/', $f);
}

function pdf_process(string $tmp, int $err): array
{
    if ($err !== UPLOAD_ERR_OK) return [null, upload_error_message($err)];
    if (!is_uploaded_file($tmp)) return [null, 'Fichier invalide.'];
    $size = (int)@filesize($tmp);
    if ($size <= 0) return [null, 'Fichier vide.'];
    if ($size > PDF_MAX_BYTES) return [null, 'Fichier trop lourd (10 Mo maximum).'];
    $head = (string)@file_get_contents($tmp, false, null, 0, 5);
    if ($head !== '%PDF-') return [null, 'Ce fichier n’est pas un PDF.'];
    $name = bin2hex(random_bytes(12)) . '.pdf';
    if (!@move_uploaded_file($tmp, uploads_dir() . '/' . $name)) return [null, 'Enregistrement impossible.'];
    @chmod(uploads_dir() . '/' . $name, 0644);
    return [$name, null];
}
