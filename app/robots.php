<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');
if (!is_production() || config('noindex', false)) {
    echo "User-agent: *\nDisallow: /\n";
    return;
}
echo "User-agent: *\nDisallow: /admin/\nDisallow: /check.php\n\nUser-agent: OAI-SearchBot\nAllow: /\nDisallow: /admin/\n\nSitemap: " . rtrim((string)config('site_url', ''), '/') . "/sitemap.xml\n";
