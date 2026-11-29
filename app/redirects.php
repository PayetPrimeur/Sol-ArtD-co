<?php
declare(strict_types=1);

// Anciennes adresses à rediriger (ex. pages de l'ancien site du client) : '/ancienne-page/' => '/nouvelle-page/'
function legacy_redirects(): array
{
    return [];
}

function legacy_redirect(string $path): void
{
    $to = legacy_redirects()[rtrim($path, '/') . '/'] ?? null;
    if ($to === null) return;
    header('Location: ' . $to, true, 301);
    exit;
}
