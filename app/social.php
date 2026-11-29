<?php
declare(strict_types=1);

function social_networks(): array
{
    return [
        'facebook'  => ['label' => 'Facebook',  'hosts' => ['facebook.com', 'fb.com', 'fb.me'],
            'icon' => '<path fill="currentColor" d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/>'],
        'linkedin'  => ['label' => 'LinkedIn',  'hosts' => ['linkedin.com', 'lnkd.in'],
            'icon' => '<path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/>'],
        'x'         => ['label' => 'X',         'hosts' => ['x.com', 'twitter.com'],
            'icon' => '<path fill="currentColor" d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.66l-5.21-6.82-5.97 6.82H1.67l7.73-8.84L1.25 2.25h6.83l4.71 6.23 5.45-6.23zm-1.16 17.52h1.83L7.08 4.13H5.12l11.96 15.64z"/>'],
        'instagram' => ['label' => 'Instagram', 'hosts' => ['instagram.com', 'instagr.am'],
            'icon' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.2" fill="currentColor"/>'],
        'youtube'   => ['label' => 'YouTube',   'hosts' => ['youtube.com', 'youtu.be'],
            'icon' => '<path fill="currentColor" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.2 3.6-6.2 3.6z"/>'],
    ];
}

function social_links(): array
{
    $m = site_texts_map();
    $out = [];
    foreach (social_networks() as $k => $n) {
        $u = trim((string)($m['social.' . $k]['fr'] ?? ''));
        if ($u !== '' && social_url_ok($k, $u)) $out[$k] = $u;
    }
    return $out;
}

function social_url_ok(string $k, string $u): bool
{
    if (!preg_match('#^https://#i', $u) || mb_strlen($u) > 250 || !filter_var($u, FILTER_VALIDATE_URL)) return false;
    $host = strtolower((string)parse_url($u, PHP_URL_HOST));
    $host = preg_replace('/^(www|m|fr|mobile)\./', '', $host);
    foreach (social_networks()[$k]['hosts'] as $h) {
        if ($host === $h || str_ends_with($host, '.' . $h)) return true;
    }
    return false;
}

function social_render(string $class = ''): string
{
    $links = social_links();
    if (!$links) return '';
    $nets = social_networks();
    $h = '<ul class="social' . ($class !== '' ? ' ' . $class : '') . '" aria-label="' . e(t('Réseaux sociaux', 'Social media')) . '">';
    foreach ($links as $k => $u) {
        $h .= '<li><a href="' . e($u) . '" target="_blank" rel="noopener noreferrer" aria-label="' . e($nets[$k]['label']) . '" title="' . e($nets[$k]['label']) . '"><svg viewBox="0 0 24 24" aria-hidden="true">' . $nets[$k]['icon'] . '</svg></a></li>';
    }
    return $h . '</ul>';
}
