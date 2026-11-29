<?php partial('page_head', [
    'eyebrow' => 'Erreur 404',
    'h1'      => 'Page <em>introuvable.</em>',
    'lead'    => 'Cette page n’existe pas ou a été déplacée.',
    'ctas'    => [['Retour à l’accueil', url('home')], ['Nos services', url('moquette')]],
]); ?>
