<?php
declare(strict_types=1);

function routes(): array
{
    return [
        'home'            => ['fr' => '/',                             'en' => '/en/'],
        'moquette'        => ['fr' => '/revetement-de-sol/',           'en' => '/en/floor-coating/'],
        'carrelage'       => ['fr' => '/carrelage/',                   'en' => '/en/tiling/'],
        'ragreage'        => ['fr' => '/ragreage-chape/',              'en' => '/en/floor-levelling/'],
        'dalle'           => ['fr' => '/dalle-beton/',                 'en' => '/en/concrete-slab/'],
        'maconnerie'      => ['fr' => '/maconnerie-clotures/',         'en' => '/en/masonry/'],
        'realisations'    => ['fr' => '/nos-realisations/',            'en' => '/en/our-work/'],
        'contact'         => ['fr' => '/contact/',                     'en' => '/en/contact/'],
        'mentions'        => ['fr' => '/mentions-legales/',            'en' => '/en/legal-notice/'],
        'confidentialite' => ['fr' => '/confidentialite/',             'en' => '/en/privacy/'],
    ];
}

function url(string $route, array $params = [], ?string $lang = null): string
{
    $lang ??= lang();
    return routes()[$route][$lang] ?? '/';
}

function route_match(string $path): ?array
{
    $langs = english_enabled() ? ['fr', 'en'] : ['fr'];
    foreach ($langs as $lang) {
        foreach (routes() as $name => $paths) {
            if ($paths[$lang] === $path) return [$name, [], $lang];
        }
    }
    return null;
}

function nav_current(string $current, string ...$keys): string
{
    return in_array($current, $keys, true) ? ' aria-current="page"' : '';
}
