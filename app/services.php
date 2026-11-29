<?php
declare(strict_types=1);

/**
 * Les services de l'entreprise. Chaque service a sa page et une entrée dans le menu « Nos services ».
 * Pour ajouter un service : une entrée ici, une route dans routes.php, ses textes dans data/pages.php,
 * ses photos dans media.php, son titre Google dans seo.php.
 */
function services(): array
{
    return [
        'moquette' => [
            'name'   => 'Moquette de pierre',
            'menu'   => 'Allées, terrasses, escaliers, plages de piscine',
            'kicker' => 'Notre spécialité',
            'icon'   => 'pierre',
            'hero'   => 'moquette-hero',
        ],
        'carrelage' => [
            'name'   => 'Carrelage',
            'menu'   => 'Pose intérieure et extérieure, tous formats',
            'kicker' => 'Intérieur & extérieur',
            'icon'   => 'carrelage',
            'hero'   => 'carrelage-hero',
        ],
        'ragreage' => [
            'name'   => 'Ragréage & chape',
            'menu'   => 'Un support plan avant tout revêtement',
            'kicker' => 'Préparation des sols',
            'icon'   => 'ragreage',
            'hero'   => 'ragreage-hero',
        ],
        'dalle' => [
            'name'   => 'Dalle béton',
            'menu'   => 'Terrasses, cours, accès garage',
            'kicker' => 'Terrassement & béton',
            'icon'   => 'dalle',
            'hero'   => 'dalle-hero',
        ],
        'maconnerie' => [
            'name'   => 'Maçonnerie & clôtures',
            'menu'   => 'Murs, murets, enduits, panneaux de clôture',
            'kicker' => 'Murs & extérieurs',
            'icon'   => 'mur',
            'hero'   => 'maconnerie-hero',
        ],
    ];
}

function service(string $key): array
{
    return services()[$key] ?? throw new InvalidArgumentException('Service inconnu : ' . $key);
}

function service_icon(string $name): string
{
    $p = [
        'pierre'    => '<circle cx="7" cy="8" r="2.4"/><circle cx="15.5" cy="6.5" r="1.8"/><circle cx="11.5" cy="12.5" r="2.6"/><circle cx="18" cy="13" r="2"/><circle cx="6.5" cy="16.5" r="1.9"/><circle cx="14" cy="18.5" r="1.7"/>',
        'carrelage' => '<rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="8"/><rect x="3" y="13" width="8" height="8"/><rect x="13" y="13" width="8" height="8"/>',
        'ragreage'  => '<path d="M3 17c3-2 6-2 9 0s6 2 9 0"/><path d="M3 12c3-2 6-2 9 0s6 2 9 0"/><path d="M14 4h7v4h-7zM17.5 8v3"/>',
        'dalle'     => '<path d="M2 15 12 10l10 5-10 5z"/><path d="M2 15v3l10 5 10-5v-3"/><path d="M7 12.5 17 17.5M12 10l5 2.5"/>',
        'mur'       => '<rect x="3" y="5" width="18" height="14"/><path d="M3 9.7h18M3 14.3h18M9 5v4.7M15 5v4.7M6 9.7v4.6M12 9.7v4.6M18 9.7v4.6M9 14.3V19M15 14.3V19"/>',
    ][$name] ?? '';
    return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round">' . $p . '</svg>';
}

/** Familles du nuancier (filtres du showroom). */
function teinte_families(): array
{
    return [
        'blancs'  => 'Blancs & clairs',
        'beiges'  => 'Beiges & ocres',
        'rouges'  => 'Rouges & terres cuites',
        'melanges'=> 'Mélanges',
        'fonces'  => 'Foncés',
    ];
}

/**
 * Nuancier de moquette de pierre (photos fournies par le client, fichiers dans www/assets/teintes/).
 * 'avg' = couleur moyenne de l'échantillon, utilisée pour les petites pastilles et le chargement.
 */
function teintes(): array
{
    return [
        'blanc-pur'      => ['Blanc pur',      'blancs',   '#B5B4B1'],
        'blanc-lez'      => ['Blanc Lez',      'blancs',   '#B2ACA5'],
        'botticino'      => ['Botticino',      'blancs',   '#AEA192'],
        'rose'           => ['Rosé',           'beiges',   '#B49471'],
        'orange'         => ['Orange',         'beiges',   '#B59165'],
        'mais'           => ['Maïs',           'beiges',   '#AB8D53'],
        'pierre'         => ['Pierre',         'beiges',   '#9A805E'],
        'saumon'         => ['Saumon',         'rouges',   '#9F6B45'],
        'blanc-saumone'  => ['Blanc saumoné',  'rouges',   '#A57A56'],
        'rouge-brique'   => ['Rouge brique',   'rouges',   '#93694B'],
        'rouge-cardinal' => ['Rouge cardinal', 'rouges',   '#8C6146'],
        'rouge-intense'  => ['Rouge intense',  'rouges',   '#8A5D42'],
        'rouge-automne'  => ['Rouge automne',  'rouges',   '#655040'],
        'azur'           => ['Azur',           'melanges', '#A2957F'],
        'arlequin'       => ['Arlequin',       'melanges', '#967D61'],
        'marron'         => ['Marron',         'fonces',   '#5C4B3B'],
        'vert-alpes'     => ['Vert Alpes',     'fonces',   '#414038'],
        'noir'           => ['Noir',           'fonces',   '#3A3531'],
    ];
}

function teinte_url(string $slug, bool $thumb = false): string
{
    return asset('assets/teintes/' . $slug . ($thumb ? '-t' : '') . '.webp');
}

/**
 * Chantiers présentés sur la page « Nos réalisations ».
 * Chaque étape : [emplacement photo (voir media.php), titre, texte].
 * 'illustration' => true : visuel d'illustration (non issu d'un chantier réel), signalé comme tel.
 */
function realisations(): array
{
    return [
        'renovation-sejour' => [
            'title'    => 'Rénovation d’un séjour, du sol brut au carrelage',
            'services' => ['ragreage', 'carrelage'],
            'place'    => '',
            'text'     => 'Dépose de l’ancien revêtement, ragréage de toute la surface, puis pose d’un carrelage grand format effet bois dans la cuisine, la salle à manger et le salon.',
            'steps'    => [
                ['real-renovation-1', 'Avant travaux', 'Ancien carrelage déposé, colle et traces à reprendre sur toute la pièce.'],
                ['real-renovation-2', 'Ragréage', 'Coulage d’un ragréage autolissant pour obtenir un support parfaitement plan.'],
                ['real-renovation-3', 'Pose du carrelage', 'Encollage et pose des lames effet bois en décalé.'],
                ['real-renovation-4', 'Résultat', 'Un sol continu, lumineux et facile à vivre, plinthes assorties.'],
            ],
        ],
        'amenagement-exterieur' => [
            'title'    => 'Aménagement extérieur : dalle béton et mur de clôture',
            'services' => ['dalle', 'maconnerie'],
            'place'    => '',
            'text'     => 'Création d’une dalle béton armé le long de la maison, puis montage d’un mur en blocs béton enduit, surmonté de panneaux de clôture.',
            'steps'    => [
                ['real-exterieur-1', 'Préparation', 'Film polyane, treillis soudé et gaine posés avant le coulage.'],
                ['real-exterieur-2', 'Coulage de la dalle', 'Béton coulé et réglé à la règle sur toute la longueur.'],
                ['real-exterieur-3', 'Dalle terminée', 'Surface lissée, raccordée au seuil de la maison et au portail.'],
                ['real-exterieur-4', 'Montage du mur', 'Élévation du mur en blocs béton sur la nouvelle dalle.'],
                ['real-exterieur-5', 'Mur fini', 'Mur enduit, couronné de panneaux de clôture occultants.'],
            ],
        ],
        'escalier-moquette' => [
            'title'    => 'Escalier extérieur en moquette de pierre',
            'services' => ['moquette'],
            'place'    => '',
            'text'     => 'Habillage complet d’un escalier extérieur en moquette de pierre, nez de marche aluminium sur chaque marche.',
            'steps'    => [
                ['real-escalier', 'Résultat', 'Un escalier antidérapant aux teintes chaudes, en continuité avec la façade.'],
            ],
        ],
        'terrasse-vague' => [
            'title'    => 'Terrasse en moquette de pierre avec incrustation',
            'services' => ['moquette'],
            'place'    => '',
            'text'     => 'Terrasse en moquette de pierre claire, bordure foncée et incrustations en forme de vague.',
            'steps'    => [
                ['real-terrasse', 'Résultat', 'Deux teintes associées pour dessiner un motif sur mesure.'],
            ],
        ],
    ];
}
