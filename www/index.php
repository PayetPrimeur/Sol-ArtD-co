<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(preg_replace('#/+#', '/', $path) ?? '/', '/');

if ($path === '/sitemap.xml') { require APP_DIR . '/sitemap.php'; exit; }
if ($path === '/robots.txt')  { require APP_DIR . '/robots.php'; exit; }

legacy_redirect($path);

if ($path !== '/' && !str_ends_with($path, '/') && route_match($path . '/') !== null) {
    $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $path . '/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

$match = route_match($path);
if ($match === null) not_found();
if (isset($_GET['edit'])) {
    // Éditeur visuel : réservé à l'administratrice connectée
    if (!edit_mode()) { header('Location: /admin/'); exit; }
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
}
[$page, $params, $lang] = $match;
lang($lang);

$meta   = ['current' => $page, 'route' => $page, 'params' => $params];
$post   = $_SERVER['REQUEST_METHOD'] === 'POST';
$thanks = isset($_GET['merci']) && !$post;

switch ($page) {
    case 'contact':
        $contact = ['ok' => false, 'errors' => [], 'form' => contact_prefill()];
        if ($post) {
            $contact = contact_handle();
            if ($contact['ok']) { header('Location: ' . url('contact') . '?merci=1#formulaire', true, 303); exit; }
        }
        render('contact', ['contact' => $contact, 'thanks' => $thanks], seo_for('contact') + $meta + ['jsonld' => business_jsonld()]);
        break;

    case 'moquette':
        render('moquette', ['key' => 'moquette'], seo_for('moquette') + $meta + ['jsonld' => service_jsonld('moquette')]);
        break;

    case 'carrelage':
    case 'dalle':
    case 'maconnerie':
        render('service', ['key' => $page], seo_for($page) + $meta + ['jsonld' => service_jsonld($page)]);
        break;

    case 'home':
        render('home', [], seo_for('home') + $meta + ['jsonld' => business_jsonld()]);
        break;

    default:
        render($page, [], seo_for($page) + $meta);
}
