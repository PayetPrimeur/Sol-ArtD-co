<?php
declare(strict_types=1);

// Textes d'origine des pages, modifiables dans l'administration (Textes).
// $f(libellé, type, texte, à-vérifier, longueur max) — types : line, text, list (un élément par ligne),
// pairs (« titre | texte », un par ligne), faq (question, réponse, ligne vide entre deux questions).
// Un texte avec « à vérifier » est souligné en rouge sur la version de test et masqué en production
// tant qu'il n'est pas coché « Contenu vérifié » dans l'administration.
$f = static fn(string $label, string $type, string $fr, ?string $check = null, int $max = 0): array => [
    'label' => $label, 'type' => $type, 'fr' => $fr, 'en' => '', 'check' => $check,
    'max' => $max ?: ['line' => 160, 'text' => 2000, 'list' => 2000, 'pairs' => 2500, 'faq' => 5000, 'bool' => 1][$type],
    'lang' => 'fr',
];
$tech = 'Caractéristique technique à confirmer par le client (selon les produits utilisés)';
$prop = 'Proposition de texte, à valider par le client';

return [
    'home' => ['label' => 'Accueil', 'group' => 'Pages', 'fields' => [
        'home.hero_eyebrow'   => $f('Bannière — petite ligne au-dessus du titre', 'line', 'Revêtements de sol · Moquette de pierre · Maçonnerie'),
        'home.hero_title'     => $f('Bannière — titre (*étoiles* = italique)', 'line', 'Des sols qui ont *du caractère.*'),
        'home.hero_text'      => $f('Bannière — texte', 'text', 'Allées, terrasses, escaliers, pièces de vie : nous préparons le support, posons le revêtement et soignons chaque finition, **de la dalle béton à la moquette de pierre**.', null, 400),
        'home.marks'          => $f('Repères (« chiffre | libellé », un par ligne)', 'pairs', "18 | Teintes de moquette de pierre\n5 | Savoir-faire, du support à la finition\n1 | Interlocuteur pour tout votre chantier", null, 300),
        'home.services_title' => $f('Services — titre', 'line', '**Du support** *à la finition.*'),
        'home.services_text'  => $f('Services — texte', 'text', 'Un beau revêtement commence par un support sain. C’est pourquoi nous réalisons l’ensemble des étapes : **préparation, dalle ou ragréage, pose et finitions**, à l’intérieur comme à l’extérieur.', null, 500),
        'home.showroom_title' => $f('Showroom — titre', 'line', 'Composez votre sol *en quelques clics.*'),
        'home.showroom_text'  => $f('Showroom — texte', 'text', 'Choisissez une teinte de fond, une bordure et un motif, puis visualisez le résultat sur une allée, une terrasse ou un escalier. Votre composition peut ensuite être jointe à votre demande de devis.', null, 500),
        'home.real_title'     => $f('Réalisations — titre', 'line', 'Nos chantiers, *étape par étape.*'),
        'home.real_text'      => $f('Réalisations — texte', 'text', 'Parce qu’un bon résultat se prépare, nous montrons aussi ce qui ne se voit plus une fois le chantier terminé.', null, 400),
        'home.method_title'   => $f('Méthode — titre', 'line', 'Un chantier *bien mené.*'),
        'home.method_steps'   => $f('Méthode — étapes (« titre | texte », une par ligne)', 'pairs', "Visite et conseil | Nous venons voir le support, prenons les mesures et vous conseillons sur le revêtement adapté.\nDevis détaillé | Un devis clair, poste par poste : préparation, fournitures, pose et finitions.\nPréparation du support | Dépose, dalle, chape ou ragréage : la base indispensable d’un sol durable.\nPose et finitions | Pose soignée, plinthes, bordures et nettoyage du chantier avant la remise des clés.", $prop, 1200),
        'home.cta_title'      => $f('Bandeau final — titre', 'line', 'Un projet ? *Parlons-en.*'),
        'home.cta_text'       => $f('Bandeau final — texte', 'text', 'Décrivez-nous votre projet : nous revenons vers vous pour convenir d’une visite et établir votre devis.', null, 300),
        'home.faq'            => $f('Questions fréquentes', 'faq', "Intervenez-vous à l’intérieur comme à l’extérieur ?\nOui : carrelage et ragréage dans les pièces de vie, moquette de pierre, dalles béton et maçonnerie à l’extérieur.\n\nPouvez-vous reprendre un sol existant ?\nOui. Selon son état, nous déposons l’ancien revêtement ou le préparons (ponçage, primaire, ragréage) avant la pose du nouveau.\n\nComment obtenir un devis ?\nRemplissez le formulaire de contact en décrivant votre projet et, si possible, la surface approximative. Nous vous recontactons pour convenir d’une visite.", $prop),
    ]],

    'realisations' => ['label' => 'Nos réalisations', 'group' => 'Pages', 'fields' => [
        'realisations.hero_title' => $f('En-tête — titre', 'line', 'Nos *réalisations.*'),
        'realisations.hero_lead'  => $f('En-tête — texte', 'text', 'Chaque chantier raconte une transformation. Suivez-les étape par étape, du support brut au résultat final.', null, 300),
    ]],

    'contact' => ['label' => 'Contact', 'group' => 'Pages', 'fields' => [
        'contact.hero_title' => $f('En-tête — titre', 'line', 'Parlons de *votre projet.*'),
        'contact.intro'      => $f('En-tête — texte', 'text', 'Décrivez-nous votre projet : nous vous recontactons pour convenir d’une visite et établir votre devis.', null, 300),
        'contact.tips'       => $f('Pour un devis rapide (un conseil par ligne)', 'list', "Le type de travaux et la pièce ou l’extérieur concerné\nLa surface approximative en m²\nL’état actuel du sol (carrelage, béton, terre…)\nLa ville du chantier et vos disponibilités", null, 600),
    ]],
    'moquette' => ['label' => 'Moquette de pierre', 'group' => 'Services', 'fields' => [
        'moquette.hero_title'  => $f('En-tête — titre', 'line', 'La moquette *de pierre.*'),
        'moquette.hero_lead'   => $f('En-tête — texte', 'text', 'Des granulats de marbre liés par une résine : un revêtement continu, sans joints, pour sublimer allées, terrasses, escaliers et plages de piscine.', $tech, 300),
        'moquette.intro_title' => $f('Présentation — titre', 'line', '**Un sol minéral**, *doux sous les pieds.*'),
        'moquette.intro_text'  => $f('Présentation — texte', 'text', "La moquette de pierre est composée de petits granulats de marbre roulés, mélangés à une résine puis étalés et lissés à la main. Le résultat : une surface **continue, sans joints**, à l’aspect naturel et chaleureux.\n\nElle se pose sur un support existant sain — dalle béton, carrelage, chape — après une préparation adaptée. Associez plusieurs teintes pour créer bordures, frises ou incrustations.", $tech),
        'moquette.points'      => $f('Les plus (un par ligne)', 'list', "Antidérapante, idéale autour des piscines\nPerméable : l’eau de pluie s’évacue à travers le revêtement\nSans joints, facile à entretenir\nRésistante aux UV et aux variations de température\n18 teintes, combinables entre elles", $tech, 600),
        'moquette.showroom_title' => $f('Showroom — titre', 'line', 'Le **showroom** *de vos envies.*'),
        'moquette.showroom_text'  => $f('Showroom — texte', 'text', 'Choisissez ce que vous composez (fond, bordure ou motif), puis cliquez sur une teinte du nuancier. Changez de scène pour voir votre sol en allée, en terrasse ou en escalier.', null, 400),
        'moquette.uses_title'  => $f('Usages — titre', 'line', 'Pour tous *vos extérieurs.*'),
        'moquette.offers'      => $f('Usages (« titre | texte », un par ligne)', 'pairs', "Allées et accès garage | Un accès propre et élégant, avec bordure contrastée pour souligner le tracé.\nTerrasses | Une surface continue, agréable pieds nus, avec motifs ou incrustations sur mesure.\nEscaliers | Marches habillées et nez de marche aluminium pour un escalier sûr et durable.\nPlages de piscine | Un revêtement antidérapant qui reste agréable au toucher, même en plein soleil.", $tech, 1200),
        'moquette.steps'       => $f('Étapes de pose (« titre | texte », une par ligne)', 'pairs', "Diagnostic du support | Contrôle de la planéité, des pentes d’écoulement et de l’état de la dalle.\nPréparation | Nettoyage, réparations et application d’un primaire d’accroche.\nMise en œuvre | Mélange granulats et résine, étalement à la règle et lissage à la main.\nSéchage et finitions | Pose des bordures et nez de marche ; la surface est praticable après séchage.", $tech, 1200),
        'moquette.faq'         => $f('Questions fréquentes', 'faq', "Peut-on poser la moquette de pierre sur un carrelage existant ?\nOui, si le carrelage est sain et bien adhérent. Il est nettoyé et préparé avec un primaire adapté avant la pose.\n\nLes couleurs du showroom sont-elles fidèles ?\nLes photos sont celles de nos échantillons réels, mais le rendu dépend de votre écran. Nous vous présentons les échantillons lors de la visite.\n\nComment l’entretenir ?\nUn simple nettoyage au jet d’eau ou au nettoyeur basse pression suffit la plupart du temps.\n\nQuel délai avant de marcher dessus ?\nIl faut attendre le séchage complet de la résine : nous vous indiquons le délai exact selon le produit et la météo.", $tech),
    ]],

    'carrelage' => ['label' => 'Carrelage', 'group' => 'Services', 'fields' => [
        'carrelage.hero_title'  => $f('En-tête — titre', 'line', 'Pose de *carrelage.*'),
        'carrelage.hero_lead'   => $f('En-tête — texte', 'text', 'Effet bois, grands formats, intérieur ou terrasse : une pose précise sur un support parfaitement préparé.', null, 300),
        'carrelage.intro_title' => $f('Présentation — titre', 'line', '**La précision**, *carreau après carreau.*'),
        'carrelage.intro_text'  => $f('Présentation — texte', 'text', "Un carrelage réussi tient autant au support qu’à la pose. Nous nous chargeons de **la dépose de l’ancien revêtement**, de la préparation du sol puis de la pose, en respectant les calepinages et les joints prévus.\n\nCuisine, séjour, salle de bains ou terrasse : nous vous conseillons sur le format et la mise en œuvre adaptés à chaque pièce.", $prop),
        'carrelage.points'      => $f('Les plus (un par ligne)', 'list', "Dépose de l’ancien sol et évacuation des gravats\nPréparation du support (ragréage si nécessaire)\nPose droite, décalée ou en chevron\nGrands formats et effet bois\nPlinthes et finitions assorties", $prop, 600),
        'carrelage.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'carrelage.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Pièces de vie | Séjour, cuisine, couloirs : des sols continus d’une pièce à l’autre.\nSalles de bains | Sols et murs, avec étanchéité sous carrelage dans les zones humides.\nTerrasses | Carrelage extérieur antidérapant, pose sur plots ou collée selon le support.\nRénovation | Reprise d’un sol existant, sans mauvaise surprise sous l’ancien revêtement.", $prop, 1200),
        'carrelage.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Dépose | Retrait de l’ancien revêtement et de la colle.\nRagréage | Mise à niveau du support pour une planéité parfaite.\nPose | Encollage, pose et réglage des carreaux.\nJoints et finitions | Joints, plinthes et nettoyage de fin de chantier.", $prop, 1200),
        'carrelage.faq'         => $f('Questions fréquentes', 'faq', "Fournissez-vous le carrelage ?\nNous pouvons le fournir ou poser celui que vous avez choisi : précisez-le lors de votre demande de devis.\n\nPeut-on poser un carrelage sur un ancien carrelage ?\nC’est parfois possible, mais la dépose est souvent préférable pour éviter les surépaisseurs et contrôler le support.", $prop),
    ]],

    'ragreage' => ['label' => 'Ragréage & chape', 'group' => 'Services', 'fields' => [
        'ragreage.hero_title'  => $f('En-tête — titre', 'line', 'Ragréage *& chape.*'),
        'ragreage.hero_lead'   => $f('En-tête — texte', 'text', 'Un sol plan, sain et prêt à recevoir carrelage, parquet ou sol souple : l’étape invisible qui fait toute la différence.', null, 300),
        'ragreage.intro_title' => $f('Présentation — titre', 'line', '**La base** *de tout beau sol.*'),
        'ragreage.intro_text'  => $f('Présentation — texte', 'text', "Après la dépose d’un ancien revêtement, le support présente souvent des creux, des restes de colle ou des différences de niveau. Le **ragréage** corrige ces défauts en quelques millimètres ; la **chape** reprend des écarts plus importants ou crée un nouveau niveau.\n\nNous diagnostiquons le support et choisissons la solution adaptée au revêtement final.", $prop),
        'ragreage.points'      => $f('Les plus (un par ligne)', 'list', "Diagnostic du support avant intervention\nRagréage autolissant fibré ou classique\nChape traditionnelle ou fluide\nCompatible avec tous les revêtements de sol\nIndispensable pour les grands formats de carrelage", $tech, 600),
        'ragreage.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'ragreage.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Ragréage | Lissage et mise à niveau de quelques millimètres avant la pose d’un revêtement.\nChape | Reprise de niveau plus importante, création de pentes ou enrobage de réseaux.\nPréparation du support | Grattage, ponçage, primaire d’accroche et rebouchage.", $tech, 1200),
        'ragreage.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Préparation | Nettoyage, ponçage des restes de colle, rebouchage des trous.\nPrimaire | Application d’un primaire pour une bonne accroche.\nCoulage | Le ragréage est coulé puis débullé pour une surface lisse.\nSéchage | Temps de séchage respecté avant la pose du revêtement.", $tech, 1200),
        'ragreage.faq'         => $f('Questions fréquentes', 'faq', "Quelle différence entre ragréage et chape ?\nLe ragréage corrige de petits défauts sur quelques millimètres ; la chape permet de reprendre des niveaux plus importants.\n\nCombien de temps avant de poser le revêtement ?\nCela dépend du produit et de l’épaisseur : nous vous l’indiquons précisément dans le devis.", $tech),
    ]],

    'dalle' => ['label' => 'Dalle béton', 'group' => 'Services', 'fields' => [
        'dalle.hero_title'  => $f('En-tête — titre', 'line', 'Dalle *béton.*'),
        'dalle.hero_lead'   => $f('En-tête — texte', 'text', 'Terrasse, cour, accès garage ou abri de jardin : une dalle armée, bien réglée, prête à durer — ou à recevoir votre futur revêtement.', null, 300),
        'dalle.intro_title' => $f('Présentation — titre', 'line', '**Des fondations solides**, *pour vos extérieurs.*'),
        'dalle.intro_text'  => $f('Présentation — texte', 'text', "Une dalle durable se joue avant le coulage : **terrassement, hérisson, film polyane, treillis soudé**, gaines et réservations. Nous préparons chaque étape puis coulons et réglons le béton pour une surface plane, avec les pentes nécessaires à l’écoulement de l’eau.\n\nLa dalle peut rester brute, être lissée ou servir de support à une moquette de pierre ou à un carrelage.", $prop),
        'dalle.points'      => $f('Les plus (un par ligne)', 'list', "Terrassement et préparation du fond de forme\nFerraillage par treillis soudé\nGaines et réservations prévues avant coulage\nPentes d’écoulement maîtrisées\nSupport idéal pour la moquette de pierre", $prop, 600),
        'dalle.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'dalle.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Terrasses | Une base saine pour profiter de l’extérieur, brute ou revêtue.\nCours et accès garage | Une dalle dimensionnée pour le passage des véhicules.\nAbris et annexes | Dalles pour abri de jardin, carport ou local technique.", $prop, 1200),
        'dalle.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Terrassement | Décaissement et préparation du fond de forme.\nPréparation | Coffrage, film polyane, treillis soudé et gaines.\nCoulage | Béton coulé, tiré à la règle et réglé.\nFinition | Talochage ou lissage selon l’usage prévu.", $prop, 1200),
        'dalle.faq'         => $f('Questions fréquentes', 'faq', "Faut-il une autorisation pour couler une dalle ?\nCela dépend de la surface et de l’usage (terrasse, abri…). Renseignez-vous auprès de votre mairie ; nous pouvons vous indiquer les éléments utiles.\n\nPeut-on poser une moquette de pierre sur une dalle neuve ?\nOui, après un temps de séchage suffisant de la dalle : nous coordonnons les deux étapes.", $prop),
    ]],

    'maconnerie' => ['label' => 'Maçonnerie & clôtures', 'group' => 'Services', 'fields' => [
        'maconnerie.hero_title'  => $f('En-tête — titre', 'line', 'Maçonnerie *& clôtures.*'),
        'maconnerie.hero_lead'   => $f('En-tête — texte', 'text', 'Murs, murets et clôtures : délimitez et protégez votre terrain avec des ouvrages solides et soignés.', null, 300),
        'maconnerie.intro_title' => $f('Présentation — titre', 'line', '**Des murs droits**, *des finitions nettes.*'),
        'maconnerie.intro_text'  => $f('Présentation — texte', 'text', "Du montage en blocs béton à l’enduit de finition, nous réalisons vos **murs de clôture, murets et murs de soutènement légers**. Pour plus d’intimité, le mur peut être surmonté de **panneaux de clôture** occultants, en composite ou en aluminium.\n\nNous coordonnons maçonnerie et sols : dalle, mur et revêtement sont pensés ensemble.", $prop),
        'maconnerie.points'      => $f('Les plus (un par ligne)', 'list', "Fondations et chaînages adaptés\nMurs en blocs béton, droits et d’aplomb\nEnduit de finition assorti à la façade\nPose de panneaux de clôture occultants\nUn seul interlocuteur avec la dalle et les sols", $prop, 600),
        'maconnerie.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'maconnerie.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Murs de clôture | Montage, chaînages et couronnement, en limite de propriété.\nMurets | Murets de jardin, jardinières et bordures maçonnées.\nEnduits | Enduit de finition sur murs neufs ou rénovation d’enduits existants.\nPanneaux de clôture | Pose de panneaux occultants sur muret ou poteaux.", $prop, 1200),
        'maconnerie.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Implantation | Traçage et fondation du mur.\nÉlévation | Montage des blocs, chaînages et poteaux.\nEnduit | Enduit de protection et de finition.\nClôture | Pose des panneaux et accessoires.", $prop, 1200),
        'maconnerie.faq'         => $f('Questions fréquentes', 'faq', "Faut-il une déclaration pour un mur de clôture ?\nDans de nombreuses communes, oui : renseignez-vous auprès de votre mairie (plan local d’urbanisme) avant le démarrage des travaux.\n\nPouvez-vous enduire le mur dans la teinte de la maison ?\nOui, l’enduit est choisi pour s’harmoniser avec votre façade.", $prop),
    ]],

];
