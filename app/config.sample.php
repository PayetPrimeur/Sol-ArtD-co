<?php
// Configuration du site. Ce fichier est un modèle : « php bin/init.php » en crée une copie (app/config.php)
// avec une clé d'installation aléatoire. Ne mettez JAMAIS app/config.php dans un dépôt public.
return [
    // 'dev' sur votre ordinateur, 'preprod' sur un hébergement de test, 'production' en ligne.
    // Hors 'production', le site demande aux moteurs de recherche de ne pas l'indexer.
    'env' => 'dev',

    // Notes de travail sur la version de test (textes à valider, « à compléter », bandeau Préproduction).
    // false = site propre, pour une présentation au client.
    'notes' => false,

    // Coordonnées de l'entreprise (affichées dans le pied de page, la page Contact et pour Google).
    // Laisser '' tant qu'elles ne sont pas confirmées : « à compléter » s'affiche sur la version de test.
    'site' => [
        'street' => '',
        'zip'    => '',
        'city'   => '',
        'area'   => '',   // zone d'intervention, ex. « Bordeaux et toute la Gironde »
        'phone'  => '',
        'email'  => '',
        'hours'  => '',   // ex. « Du lundi au vendredi, 8 h – 18 h »
    ],

    // Clé Google Maps Embed API (facultative). Vide : la carte utilise le lien d'intégration public.
    'google_maps_key' => '',

    // Pas de version anglaise pour ce site.
    'english' => false,

    // Adresse qui reçoit les demandes de devis du formulaire
    'contact_email' => '',
    // 'contact_to' => 'autre-adresse@exemple.fr',

    // Base de données. En local : SQLite (aucune installation). En ligne (OVH) : MySQL, voir le bloc ci-dessous.
    'db' => [
        'driver' => 'sqlite',
        'path'   => __DIR__ . '/../storage/dev.sqlite',
    ],
    /* En ligne, remplacez le bloc 'db' par :
    'db' => [
        'driver' => 'mysql',
        'host'   => 'xxxxx.mysql.db',   // fourni par OVH à la création de la base
        'name'   => 'xxxxx',
        'user'   => 'xxxxx',
        'pass'   => 'xxxxx',
    ],
    */

    // Adresse publique du site (OBLIGATOIRE en ligne), sans « / » final
    'site_url' => 'http://localhost:8002',

    // À mettre à true UNIQUEMENT si l'hébergeur place le site derrière un proxy qui renseigne X-Forwarded-For
    'trust_proxy' => false,

    // E-mails. 'log' = écrits dans storage/logs/mail.log (local, rien ne part).
    'mail' => ['driver' => 'log'],
    /* En ligne :
    'mail' => [
        'driver'     => 'smtp',
        'host'       => 'ssl0.ovh.net',
        'port'       => 465,
        'encryption' => 'ssl',
        'user'       => 'contact@domaine-du-client.fr',
        'pass'       => 'mot de passe de cette adresse e-mail',
        'from'       => 'contact@domaine-du-client.fr',
        'from_name'  => 'Sol & ArtDéco',
    ],
    */

    // Mentions légales : à compléter avec les informations réelles de l'entreprise.
    'legal' => [
        'company'   => '',   // raison sociale (par défaut : Sol & ArtDéco)
        'form'      => '',   // forme juridique (EI, SARL, SAS…)
        'capital'   => '',
        'address'   => '',   // siège social (par défaut : adresse ci-dessus)
        'siren'     => '',
        'rcs'       => '',   // ou RM (répertoire des métiers) pour un artisan
        'vat'       => '',
        'director'  => '',   // directeur de la publication
        'insurance' => '',   // assurance décennale : assureur, n° de contrat, zone couverte
        'dpo_email' => '',
    ],

    // Clé d'installation : protège la page de diagnostic (/check.php) et la première configuration de l'administration
    'install_key' => '__INSTALL_KEY__',
];
