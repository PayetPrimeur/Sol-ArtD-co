<?php
declare(strict_types=1);

// Coordonnées de l'entreprise. Les valeurs vides s'affichent « à compléter » sur la version de test
// et disparaissent en production. On peut aussi les surcharger dans app/config.php (bloc 'site').
function site(string $key): string
{
    $d = [
        'name'     => 'Sol & ArtDéco',
        'tagline'  => 'Entrepreneur spécialisé dans les revêtements de sol',
        'slogan'   => 'Chaque projet est unique, comme vous !',
        'street'   => '',
        'zip'      => '',
        'city'     => '',
        'country'  => 'France',
        'area'     => '',   // zone d'intervention, ex. « Bordeaux et toute la Gironde »
        'phone'    => '07 43 32 54 31',
        'email'    => 'solartdeco33@gmail.com',
    ];
    if (in_array($key, site_info_keys(), true)) {
        $a = trim((string)(site_texts_map()['info.' . $key]['fr'] ?? ''));
        if ($a !== '') return $a;   // modifié dans l'administration (Coordonnées)
    }
    $v = config('site.' . $key);
    return is_string($v) && $v !== '' ? $v : ($d[$key] ?? '');
}

/** Coordonnées modifiables par la cliente dans l'administration (page « Coordonnées »). */
function site_info_keys(): array
{
    return ['phone', 'email', 'street', 'zip', 'city', 'area'];
}

function hour_label(string $t): string
{
    if (!preg_match('/^(\d{1,2}):(\d{2})$/', $t, $m)) return $t;
    return (int)$m[1] . ' h' . ($m[2] !== '00' ? ' ' . $m[2] : '');
}

/** Horaires d'ouverture : [jour, créneau ou '' si fermé, code schema.org, ouverture, fermeture]. */
function opening_hours(): array
{
    $saved = json_decode((string)(site_texts_map()['info.hours']['fr'] ?? ''), true);
    if (is_array($saved) && count($saved) === 7) {
        $days = [['Lundi', 'Mo'], ['Mardi', 'Tu'], ['Mercredi', 'We'], ['Jeudi', 'Th'], ['Vendredi', 'Fr'], ['Samedi', 'Sa'], ['Dimanche', 'Su']];
        $out = [];
        foreach ($days as $i => [$day, $code]) {
            [$o, $c] = [(string)($saved[$i][0] ?? ''), (string)($saved[$i][1] ?? '')];
            $out[] = $o !== '' && $c !== '' ? [$day, hour_label($o) . ' – ' . hour_label($c), $code, $o, $c] : [$day, '', $code, '', ''];
        }
        return $out;
    }
    return [
        ['Lundi',    '8 h 30 – 18 h',    'Mo', '08:30', '18:00'],
        ['Mardi',    '8 h 30 – 18 h',    'Tu', '08:30', '18:00'],
        ['Mercredi', '8 h 30 – 18 h',    'We', '08:30', '18:00'],
        ['Jeudi',    '8 h 30 – 18 h',    'Th', '08:30', '18:00'],
        ['Vendredi', '8 h 30 – 17 h',    'Fr', '08:30', '17:00'],
        ['Samedi',   '9 h – 12 h 30',    'Sa', '09:00', '12:30'],
        ['Dimanche', '',                 'Su', '', ''],
    ];
}

/** Tableau des horaires (le jour courant est mis en avant). */
function hours_table(string $class = 'hours'): string
{
    $today = (int)date('N') - 1;
    $h = '<table class="' . e($class) . '"><caption class="sr-only">Horaires d’ouverture</caption><tbody>';
    foreach (opening_hours() as $i => [$day, $slot]) {
        $h .= '<tr' . ($i === $today ? ' class="is-today"' : '') . '><th scope="row">' . e($day) . '</th><td>' . ($slot !== '' ? e($slot) : '<span class="closed">Fermé</span>') . '</td></tr>';
    }
    return $h . '</tbody></table>';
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
    return !show_notes() ? '' : '<span class="todo">' . e($label) . '</span>';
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
