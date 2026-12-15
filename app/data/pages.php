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
        'home.hero_eyebrow'   => $f('Bannière — titre principal pour Google (petite ligne manuscrite)', 'line', 'Moquette de pierre, carrelage et revêtements de sol'),
        'home.hero_title'     => $f('Bannière — accroche (*étoiles* = manuscrit)', 'line', 'Des sols qui ont *du caractère.*'),
        'home.hero_text'      => $f('Bannière — texte', 'text', 'Allées, terrasses, escaliers, pièces de vie : nous préparons le support, posons le revêtement et soignons chaque finition, **de la dalle béton à la moquette de pierre**.', null, 400),
        'home.marks'          => $f('Repères (« chiffre | libellé », un par ligne)', 'pairs', "18 | Teintes de moquette de pierre\n4 | Savoir-faire, du support à la finition\n1 | Interlocuteur pour tout votre chantier", null, 300),
        'home.services_title' => $f('Services — titre', 'line', '**Du support** *à la finition.*'),
        'home.services_text'  => $f('Services — texte', 'text', 'Un beau revêtement commence par un support sain. C’est pourquoi nous réalisons l’ensemble des étapes : **préparation, dalle ou ragréage, pose et finitions**, sur les sols comme sur les murs, à l’intérieur comme à l’extérieur.', null, 500),
        'home.showroom_title' => $f('Showroom — titre', 'line', 'Composez votre sol *en quelques clics.*'),
        'home.showroom_text'  => $f('Showroom — texte', 'text', 'Choisissez une teinte de fond, une bordure et un motif, puis visualisez le résultat sur une allée, une terrasse ou un escalier. Votre composition peut ensuite être jointe à votre demande de devis.', null, 500),
        'home.real_title'     => $f('Réalisations — titre', 'line', 'Nos chantiers, *étape par étape.*'),
        'home.real_text'      => $f('Réalisations — texte', 'text', 'Parce qu’un bon résultat se prépare, nous montrons aussi ce qui ne se voit plus une fois le chantier terminé.', null, 400),
        'home.method_title'   => $f('Méthode — titre', 'line', 'Un chantier *bien mené.*'),
        'home.method_steps'   => $f('Méthode — étapes (« titre | texte », une par ligne)', 'pairs', "Visite et conseil | Nous venons voir le support, prenons les mesures et vous conseillons sur le revêtement adapté.\nDevis détaillé | Un devis clair, poste par poste : préparation, fournitures, pose et finitions.\nPréparation du support | Dépose, dalle, chape ou ragréage : la base indispensable d’un sol durable.\nPose et finitions | Pose soignée, plinthes, bordures et nettoyage du chantier avant la remise des clés.", $prop, 1200),
        'home.cta_title'      => $f('Bandeau final — titre', 'line', 'Un projet ? *Parlons-en.*'),
        'home.cta_text'       => $f('Bandeau final — texte', 'text', 'Décrivez-nous votre projet : nous revenons vers vous pour convenir d’une visite et établir votre devis.', null, 300),
        'home.faq'            => $f('Questions fréquentes', 'faq', "Intervenez-vous à l’intérieur comme à l’extérieur ?\nOui : revêtements de sols et de murs dans les pièces de vie, moquette de pierre, résine, aménagements extérieurs et maçonnerie dehors.\n\nPouvez-vous reprendre un sol existant ?\nOui. Selon son état, nous déposons l’ancien revêtement ou le préparons (ponçage, primaire, ragréage) avant la pose du nouveau.\n\nComment obtenir un devis ?\nRemplissez le formulaire de contact en décrivant votre projet et, si possible, la surface approximative. Nous vous recontactons pour convenir d’une visite.", $prop),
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
    'moquette' => ['label' => 'Moquette de pierre & résine', 'group' => 'Services', 'fields' => [
        'moquette.hero_title'  => $f('En-tête — titre', 'line', 'Moquette de pierre *& résine.*'),
        'moquette.hero_lead'   => $f('En-tête — texte', 'text', 'Des granulats de marbre liés par une résine : un revêtement continu, sans joints, pour sublimer allées, terrasses, escaliers et plages de piscine.', $tech, 300),
        'moquette.intro_title' => $f('Présentation — titre', 'line', '**Un sol minéral**, *doux sous les pieds.*'),
        'moquette.intro_text'  => $f('Présentation — texte', 'text', "La moquette de pierre est composée de petits granulats de marbre roulés, mélangés à une résine puis étalés et lissés à la main. Le résultat : une surface **continue, sans joints**, à l’aspect naturel et chaleureux.\n\nElle se pose sur un support existant sain — dalle béton, carrelage, chape — après une préparation adaptée. Associez plusieurs teintes pour créer bordures, frises ou incrustations.\n\nNous réalisons aussi des **sols en résine** : une surface lisse et continue, sans joints, pour un garage, une pièce de vie ou un local professionnel.", $tech),
        'moquette.points'      => $f('Les plus (un par ligne)', 'list', "Antidérapante, idéale autour des piscines\nPerméable : l’eau de pluie s’évacue à travers le revêtement\nSans joints, facile à entretenir\nRésistante aux UV et aux variations de température\n18 teintes, combinables entre elles", $tech, 600),
        'moquette.showroom_title' => $f('Showroom — titre', 'line', 'Le **showroom** *de vos envies.*'),
        'moquette.showroom_text'  => $f('Showroom — texte', 'text', 'Choisissez ce que vous composez (fond, bordure ou motif), puis cliquez sur une teinte du nuancier. Changez de scène pour voir votre sol en allée, en terrasse ou en escalier.', null, 400),
        'moquette.uses_title'  => $f('Usages — titre', 'line', 'Pour tous *vos extérieurs.*'),
        'moquette.offers'      => $f('Usages (« titre | texte », un par ligne)', 'pairs', "Allées et accès garage | Un accès propre et élégant, avec bordure contrastée pour souligner le tracé.\nTerrasses | Une surface continue, agréable pieds nus, avec motifs ou incrustations sur mesure.\nEscaliers | Marches habillées et nez de marche aluminium pour un escalier sûr et durable.\nPlages de piscine | Un revêtement antidérapant qui reste agréable au toucher, même en plein soleil.", $tech, 1200),
        'moquette.steps'       => $f('Étapes de pose (« titre | texte », une par ligne)', 'pairs', "Diagnostic du support | Contrôle de la planéité, des pentes d’écoulement et de l’état de la dalle.\nPréparation | Nettoyage, réparations et application d’un primaire d’accroche.\nMise en œuvre | Mélange granulats et résine, étalement à la règle et lissage à la main.\nSéchage et finitions | Pose des bordures et nez de marche ; la surface est praticable après séchage.", $tech, 1200),
        'moquette.faq'         => $f('Questions fréquentes', 'faq', "Quelle différence entre moquette de pierre et sol en résine ?\nLa moquette de pierre associe des granulats de marbre à une résine qui les lie : la surface est texturée, drainante et antidérapante, idéale dehors. Un sol en résine forme une surface lisse et continue, très facile à nettoyer, plutôt à l’intérieur. Nous vous conseillons selon l’usage.\n\nPeut-on poser la moquette de pierre sur un carrelage existant ?\nOui, si le carrelage est sain et bien adhérent. Il est nettoyé et préparé avec un primaire adapté avant la pose.\n\nLes couleurs du showroom sont-elles fidèles ?\nLes photos sont celles de nos échantillons réels, mais le rendu dépend de votre écran. Nous vous présentons les échantillons lors de la visite.\n\nComment l’entretenir ?\nUn simple nettoyage au jet d’eau ou au nettoyeur basse pression suffit la plupart du temps.\n\nQuel délai avant de marcher dessus ?\nIl faut attendre le séchage complet de la résine : nous vous indiquons le délai exact selon le produit et la météo.", $tech),
    ]],

    'carrelage' => ['label' => 'Revêtements de sols et de murs', 'group' => 'Services', 'fields' => [
        'carrelage.hero_title'  => $f('En-tête — titre', 'line', 'Revêtements *de sols et de murs.*'),
        'carrelage.hero_lead'   => $f('En-tête — texte', 'text', 'Carrelage, parquet flottant, faïence, enduits décoratifs : nous préparons le support puis posons vos revêtements, au sol comme au mur, à l’intérieur comme à l’extérieur.', null, 300),
        'carrelage.intro_title' => $f('Présentation — titre', 'line', '**La précision**, *carreau après carreau.*'),
        'carrelage.intro_text'  => $f('Présentation — texte', 'text', "Un revêtement réussi tient autant au support qu’à la pose. Nous nous chargeons de **la dépose de l’ancien revêtement**, de la **préparation du support (ragréage ou chape)** puis de la pose, au sol comme au mur, en respectant les calepinages et les joints prévus.\n\nCuisine, séjour, salle de bains ou terrasse : nous vous conseillons sur le format et la mise en œuvre adaptés à chaque pièce.", $prop),
        'carrelage.points'      => $f('Les plus (un par ligne)', 'list', "Dépose de l’ancien revêtement et évacuation des gravats\nRagréage ou chape pour un support parfaitement plan\nCarrelage et parquet flottant au sol\nFaïence, carrelage mural et enduits décoratifs\nPose droite, décalée ou en chevron, grands formats et effet bois\nPlinthes et finitions assorties", $prop, 600),
        'carrelage.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'carrelage.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Pièces de vie | Séjour, cuisine, couloirs : des sols continus d’une pièce à l’autre.\nSalles de bains et cuisines | Sols, faïence murale et crédences, avec étanchéité sous carrelage dans les zones humides.\nParquet flottant | Pose sur sous-couche adaptée, plinthes et seuils assortis, pour des pièces chaleureuses.\nMurs et enduits décoratifs | Faïence, carrelage mural ou enduit décoratif pour donner du caractère à vos murs.\nRagréage et chape | Mise à niveau du support avant tout revêtement : quelques millimètres ou une vraie reprise de niveau.\nTerrasses | Carrelage extérieur antidérapant, pose sur plots ou collée selon le support.\nRénovation | Reprise d’un sol existant, sans mauvaise surprise sous l’ancien revêtement.", $prop, 1200),
        'carrelage.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Dépose | Retrait de l’ancien revêtement et de la colle.\nRagréage | Mise à niveau du support pour une planéité parfaite.\nPose | Encollage, pose et réglage des carreaux.\nJoints et finitions | Joints, plinthes et nettoyage de fin de chantier.", $prop, 1200),
        'carrelage.faq'         => $f('Questions fréquentes', 'faq', "Fournissez-vous le carrelage ?\nNous pouvons le fournir ou poser celui que vous avez choisi : précisez-le lors de votre demande de devis.\n\nPeut-on poser un carrelage sur un ancien carrelage ?\nC’est parfois possible, mais la dépose est souvent préférable pour éviter les surépaisseurs et contrôler le support.\n\nQuelle différence entre ragréage et chape ?\nLe ragréage corrige de petits défauts sur quelques millimètres ; la chape permet de reprendre des niveaux plus importants.", $prop),
    ]],

    'dalle' => ['label' => 'Aménagements extérieurs', 'group' => 'Services', 'fields' => [
        'dalle.hero_title'  => $f('En-tête — titre', 'line', 'Aménagements *extérieurs.*'),
        'dalle.hero_lead'   => $f('En-tête — texte', 'text', 'Allées, terrasses, cours et plages de piscine : du terrassement à la dalle béton, des extérieurs solides, résistants aux intempéries et au temps.', null, 300),
        'dalle.intro_title' => $f('Présentation — titre', 'line', '**Des fondations solides**, *pour vos extérieurs.*'),
        'dalle.intro_text'  => $f('Présentation — texte', 'text', "Un bel aménagement extérieur se joue avant le revêtement : **terrassement, hérisson, film polyane, treillis soudé**, gaines et réservations. Nous préparons chaque étape puis coulons et réglons la dalle béton pour une surface plane, avec les pentes nécessaires à l’écoulement de l’eau.\n\nLa dalle peut rester brute, être lissée ou recevoir une moquette de pierre, une résine ou un carrelage extérieur : nous pensons l’aménagement dans son ensemble.", $prop),
        'dalle.points'      => $f('Les plus (un par ligne)', 'list', "Terrassement et préparation du fond de forme\nFerraillage par treillis soudé\nGaines et réservations prévues avant coulage\nPentes d’écoulement maîtrisées\nSupport idéal pour la moquette de pierre et la résine", $prop, 600),
        'dalle.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'dalle.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Terrasses | Une base saine pour profiter de l’extérieur, brute ou revêtue.\nCours, allées et accès garage | Une dalle dimensionnée pour le passage des véhicules.\nPlages de piscine | Un tour de piscine stable et bien drainé, prêt à recevoir un revêtement antidérapant.\nAbris et annexes | Dalles pour abri de jardin, carport ou local technique.\nBordures et raccords | Bordures, seuils et raccords soignés avec la maison et le jardin.", $prop, 1200),
        'dalle.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Terrassement | Décaissement et préparation du fond de forme.\nPréparation | Coffrage, film polyane, treillis soudé et gaines.\nCoulage | Béton coulé, tiré à la règle et réglé.\nFinition | Talochage ou lissage selon l’usage prévu.", $prop, 1200),
        'dalle.faq'         => $f('Questions fréquentes', 'faq', "Faut-il une autorisation pour couler une dalle ?\nCela dépend de la surface et de l’usage (terrasse, abri…). Renseignez-vous auprès de votre mairie ; nous pouvons vous indiquer les éléments utiles.\n\nPeut-on poser une moquette de pierre sur une dalle neuve ?\nOui, après un temps de séchage suffisant de la dalle : nous coordonnons les deux étapes.", $prop),
    ]],

    'maconnerie' => ['label' => 'Divers travaux de maçonnerie', 'group' => 'Services', 'fields' => [
        'maconnerie.hero_title'  => $f('En-tête — titre', 'line', 'Travaux *de maçonnerie.*'),
        'maconnerie.hero_lead'   => $f('En-tête — texte', 'text', 'Terrasses, murs, murets, dalles, cloisons, ragréage, clôtures : solide aujourd’hui, beau demain.', null, 300),
        'maconnerie.intro_title' => $f('Présentation — titre', 'line', '**Des murs droits**, *des finitions nettes.*'),
        'maconnerie.intro_text'  => $f('Présentation — texte', 'text', "Du montage en blocs béton à l’enduit de finition, nous réalisons vos **murs de clôture, murets et murs de soutènement légers**. Pour plus d’intimité, le mur peut être surmonté de **panneaux de clôture** occultants, en composite ou en aluminium.\n\nNous coordonnons maçonnerie et sols : dalle, mur et revêtement sont pensés ensemble.", $prop),
        'maconnerie.points'      => $f('Les plus (un par ligne)', 'list', "Fondations et chaînages adaptés\nMurs en blocs béton, droits et d’aplomb\nEnduit de finition assorti à la façade\nPose de panneaux de clôture occultants\nUn seul interlocuteur avec la dalle et les sols", $prop, 600),
        'maconnerie.uses_title'  => $f('Prestations — titre', 'line', 'Nos *prestations.*'),
        'maconnerie.offers'      => $f('Prestations (« titre | texte », une par ligne)', 'pairs', "Murs de clôture | Montage, chaînages et couronnement, en limite de propriété.\nMurets | Murets de jardin, jardinières et bordures maçonnées.\nEnduits | Enduit de finition sur murs neufs ou rénovation d’enduits existants.\nPanneaux de clôture | Pose de panneaux occultants sur muret ou poteaux.\nCloisons | Montage de cloisons intérieures pour réaménager vos espaces.\nEt tous vos projets sur mesure | Seuils, reprises, socles, ouvertures : parlez-nous de votre projet.", $prop, 1200),
        'maconnerie.steps'       => $f('Étapes (« titre | texte », une par ligne)', 'pairs', "Implantation | Traçage et fondation du mur.\nÉlévation | Montage des blocs, chaînages et poteaux.\nEnduit | Enduit de protection et de finition.\nClôture | Pose des panneaux et accessoires.", $prop, 1200),
        'maconnerie.faq'         => $f('Questions fréquentes', 'faq', "Faut-il une déclaration pour un mur de clôture ?\nDans de nombreuses communes, oui : renseignez-vous auprès de votre mairie (plan local d’urbanisme) avant le démarrage des travaux.\n\nPouvez-vous enduire le mur dans la teinte de la maison ?\nOui, l’enduit est choisi pour s’harmoniser avec votre façade.", $prop),
    ]],

];
