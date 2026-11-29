<?php
declare(strict_types=1);

// Coordonnées de l'entreprise. Les valeurs vides s'affichent « à compléter » sur la version de test
// et disparaissent en production. On peut aussi les surcharger dans app/config.php (bloc 'site').
function site(string $key): string
{
    $d = [
        'name'     => 'Sol & ArtDéco',
        'tagline'  => 'Revêtements de sol, moquette de pierre et maçonnerie',
        'street'   => '',
        'zip'      => '',
        'city'     => '',
        'country'  => 'France',
        'area'     => '',   // zone d'intervention, ex. « Bordeaux et toute la Gironde »
        'phone'    => '',
        'email'    => '',
        'hours'    => '',   // ex. « Du lundi au vendredi, 8 h – 18 h »
    ];
    $v = config('site.' . $key);
    return is_string($v) && $v !== '' ? $v : ($d[$key] ?? '');
}

function site_address(): string
{
    $city = trim(site('zip') . ' ' . site('city'));
    return trim(implode(', ', array_filter([site('street'), $city])), ', ');
}

/** Affiche une coordonnée, ou « à compléter » en préproduction. */
function site_or_todo(string $key, string $label = 'à compléter'): string
{
    $v = site($key);
    if ($v !== '') return e($v);
    return is_production() ? '' : '<span class="todo">' . e($label) . '</span>';
}

function maps_query(): string
{
    return site('name') . ', ' . site_address();
}

function maps_url(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(maps_query());
}

function maps_embed_url(): string
{
    $q = rawurlencode(maps_query());
    $key = trim((string)config('google_maps_key', ''));
    if ($key !== '') return 'https://www.google.com/maps/embed/v1/place?key=' . rawurlencode($key) . '&q=' . $q . '&zoom=13&language=fr';
    return 'https://maps.google.com/maps?q=' . $q . '&z=13&hl=fr&output=embed';
}
