<?php
declare(strict_types=1);

// Titres et descriptions pour Google (balises <title> et meta description).
function seo_pages(): array
{
    return [
        'home' => [
            'Sol & ArtDéco – Moquette de pierre, carrelage, dalle béton et maçonnerie',
            'Sol & ArtDéco aménage vos sols intérieurs et extérieurs : moquette de pierre, carrelage, ragréage, dalle béton, murs et clôtures. Showroom de teintes en ligne et devis sur demande.',
        ],
        'moquette' => [
            'Moquette de pierre – Allées, terrasses, escaliers | Sol & ArtDéco',
            'Moquette de pierre pour allées, terrasses, escaliers et plages de piscine. Composez votre sol dans notre showroom en ligne parmi 18 teintes, avec bordures et incrustations.',
        ],
        'carrelage' => [
            'Pose de carrelage intérieur et extérieur | Sol & ArtDéco',
            'Pose de carrelage tous formats : effet bois, grands formats, terrasses. Dépose de l’ancien revêtement, préparation du support et finitions soignées.',
        ],
        'ragreage' => [
            'Ragréage et chape – Préparation des sols | Sol & ArtDéco',
            'Ragréage autolissant et chape pour obtenir un support plan et sain avant la pose de carrelage, parquet ou sol souple.',
        ],
        'dalle' => [
            'Dalle béton – Terrasse, cour, accès garage | Sol & ArtDéco',
            'Création de dalles béton armé pour terrasses, cours et accès garage : préparation, ferraillage, coulage et finition.',
        ],
        'maconnerie' => [
            'Maçonnerie, murs et clôtures | Sol & ArtDéco',
            'Construction de murs et murets en blocs béton, enduits de façade et pose de panneaux de clôture.',
        ],
        'realisations' => [
            'Nos réalisations – Chantiers en images | Sol & ArtDéco',
            'Découvrez nos chantiers étape par étape : rénovation de sols, carrelage, dalle béton, murs de clôture et moquette de pierre.',
        ],
        'contact' => [
            'Contact et demande de devis | Sol & ArtDéco',
            'Contactez Sol & ArtDéco pour votre projet de sol ou d’aménagement extérieur : demande de devis, conseils et prise de rendez-vous.',
        ],
        'mentions' => [
            'Mentions légales | Sol & ArtDéco',
            'Mentions légales du site Sol & ArtDéco : éditeur, directeur de la publication, hébergeur et propriété intellectuelle.',
        ],
        'confidentialite' => [
            'Politique de confidentialité | Sol & ArtDéco',
            'Comment Sol & ArtDéco collecte, utilise et protège vos données personnelles, et comment exercer vos droits.',
        ],
    ];
}

function seo_for(string $key): array
{
    [$title, $desc] = seo_pages()[$key];
    return ['title' => $title, 'description' => $desc];
}

function business_jsonld(): string
{
    $base = rtrim((string)config('site_url', ''), '/');
    $d = [
        '@context' => 'https://schema.org',
        '@type'    => 'HomeAndConstructionBusiness',
        'name'     => site('name'),
        'url'      => $base . '/',
        'description' => site('tagline'),
    ];
    if (site('email') !== '') $d['email'] = site('email');
    if (site('phone') !== '') $d['telephone'] = '+33 ' . ltrim(site('phone'), '0');
    if (site('city') !== '') {
        $d['address'] = ['@type' => 'PostalAddress', 'streetAddress' => site('street'), 'postalCode' => site('zip'),
                         'addressLocality' => site('city'), 'addressCountry' => 'FR'];
    }
    $d['openingHoursSpecification'] = array_values(array_map(fn($o) => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'https://schema.org/' . ['Mo'=>'Monday','Tu'=>'Tuesday','We'=>'Wednesday','Th'=>'Thursday','Fr'=>'Friday','Sa'=>'Saturday'][$o[2]], 'opens' => $o[3], 'closes' => $o[4]], array_filter(opening_hours(), fn($o) => $o[1] !== '')));
    if (site('area') !== '') $d['areaServed'] = site('area');
    $d['makesOffer'] = array_values(array_map(fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['name']]], services()));
    $same = array_values(social_links());
    if ($same) $d['sameAs'] = $same;
    return jsonld($d);
}

function service_jsonld(string $key): string
{
    $base = rtrim((string)config('site_url', ''), '/');
    $s = service($key);
    $d = [
        '@context' => 'https://schema.org',
        '@type'    => 'Service',
        'name'     => $s['name'],
        'serviceType' => $s['name'],
        'provider' => ['@type' => 'HomeAndConstructionBusiness', 'name' => site('name'), 'url' => $base . '/'],
        'url'      => $base . url($key),
    ];
    if (site('area') !== '') $d['areaServed'] = site('area');
    $crumbs = [
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => $base . url('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $s['name'], 'item' => $base . url($key)],
        ],
    ];
    return jsonld($d) . "\n" . jsonld($crumbs);
}

function jsonld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}
