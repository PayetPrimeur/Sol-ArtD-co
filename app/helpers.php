<?php
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function lang(?string $set = null): string
{
    static $lang = 'fr';
    if ($set !== null && in_array($set, ['fr', 'en'], true)) $lang = $set;
    return $lang;
}

function t(string $fr, string $en): string
{
    return lang() === 'en' ? $en : $fr;
}

function english_enabled(): bool
{
    return (bool)config('english', false);
}

/**
 * Notes de travail (pointillés « à valider », « à compléter », bandeau Préproduction, mentions
 * « Visuel d'illustration »). Masquées par défaut ; mettre 'notes' => true dans app/config.php
 * pour les afficher sur la version de test. Jamais affichées en production.
 */
function show_notes(): bool
{
    return !is_production() && (bool)config('notes', false);
}

function asset(string $path): string
{
    $f = WWW_DIR . '/' . $path;
    return '/' . $path . (is_file($f) ? '?v=' . filemtime($f) : '');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s));
    $s = strtr($s, ['à'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o',
                    'ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','œ'=>'oe','æ'=>'ae','ñ'=>'n']);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-') ?: 'item';
}

function phone_href(string $phone): string
{
    $d = preg_replace('/[^0-9+]/', '', $phone) ?? '';
    if (str_starts_with($d, '0')) $d = '+33' . substr($d, 1);
    return 'tel:' . $d;
}

function render(string $view, array $vars = [], array $page = []): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP_DIR . '/views/' . $view . '.php';
    $content = ob_get_clean();
    require APP_DIR . '/views/layout.php';
}

function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require APP_DIR . '/views/_' . $name . '.php';
}

function not_found(): never
{
    http_response_code(404);
    render('404', [], ['title' => t('Page introuvable', 'Page not found') . ' · ' . site('name'), 'noindex' => true]);
    exit;
}
