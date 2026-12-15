<?php
declare(strict_types=1);

// Anciennes adresses à rediriger (ex. pages de l'ancien site du client) : '/ancienne-page/' => '/nouvelle-page/'
function legacy_redirects(): array
{
    return [
        // Anciennes adresses des pages de services (versions de travail du site)
        '/carrelage/'           => '/revetements-sols-murs/',
        '/ragreage-chape/'      => '/revetements-sols-murs/',
        '/moquette-de-pierre/'  => '/moquette-de-pierre-resine/',
        '/revetement-de-sol/'   => '/moquette-de-pierre-resine/',
        '/dalle-beton/'         => '/amenagements-exterieurs/',
        '/maconnerie-clotures/' => '/travaux-de-maconnerie/',
    ];
}

function legacy_redirect(string $path): void
{
    $to = legacy_redirects()[rtrim($path, '/') . '/'] ?? null;
    if ($to === null) return;
    header('Location: ' . $to, true, 301);
    exit;
}
