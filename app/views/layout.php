<?php
$title   = $page['title'] ?? site('name');
$current = $page['current'] ?? '';
$base    = rtrim((string)config('site_url', ''), '/');
$path    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canon   = $base . $path;
$svcs    = services();
?>
<!doctype html>
<html lang="fr"<?= edit_mode() ? ' class="is-editing"' : '' ?>>
<head>
<meta charset="utf-8">
<script nonce="<?= CSP_NONCE ?>">document.documentElement.classList.add("js")</script>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($title) ?></title>
<?php if (!empty($page['description'])): ?><meta name="description" content="<?= e($page['description']) ?>">
<?php endif ?>
<?php if (!empty($page['noindex']) || !is_production()): ?><meta name="robots" content="noindex,nofollow">
<?php endif ?>
<?php if (empty($page['noindex'])): ?><link rel="canonical" href="<?= e($canon) ?>">
<?php endif ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(site('name')) ?>">
<meta property="og:locale" content="fr_FR">
<meta property="og:title" content="<?= e($title) ?>">
<?php if (!empty($page['description'])): ?><meta property="og:description" content="<?= e($page['description']) ?>">
<?php endif ?>
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($base . '/assets/img/og-image.jpg') ?>">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta name="theme-color" content="#8B1A1E">
<link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>">
<link rel="preload" href="/assets/fonts/albert-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/mystery-quest-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if (!empty($page['jsonld'])): ?><?= $page['jsonld'] ?>
<?php endif ?>
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<header class="nav">
  <div class="shell nav-in">
    <a class="brand" href="<?= e(url('home')) ?>" aria-label="<?= e(site('name')) ?> – accueil">
      <img class="brand-mark" src="<?= e(asset('assets/img/logo-diamant.svg')) ?>" alt="" width="36" height="46">
      <span class="brand-txt"><span class="brand-name">Sol <b>&amp;</b> ArtDéco</span><small>Revêtements · Moquette de pierre · Maçonnerie</small></span>
    </a>

    <nav class="nav-links" id="menu" aria-label="Navigation principale">
      <a href="<?= e(url('home')) ?>"<?= nav_current($current, 'home') ?>>Accueil</a>
      <div class="dd">
        <button type="button" class="dd-btn<?= isset($svcs[$current]) ? ' is-current' : '' ?>" aria-expanded="false" aria-controls="dd-services">
          Nos services<svg class="chev" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5 6 6.5l5-5" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
        </button>
        <div class="dd-menu" id="dd-services">
          <ul class="dd-list">
            <?php foreach ($svcs as $k => $s): ?><li><a class="dd-item" href="<?= e(url($k)) ?>"<?= nav_current($current, $k) ?>><?= e($s['name']) ?></a></li><?php endforeach ?>
          </ul>
        </div>
      </div>
      <a href="<?= e(url('realisations')) ?>"<?= nav_current($current, 'realisations') ?>>Nos réalisations</a>
      <a href="<?= e(url('contact')) ?>"<?= nav_current($current, 'contact') ?>>Contact</a>
      <?php if (site('phone') !== ''): ?><a class="nav-tel" href="<?= e(phone_href(site('phone'))) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg><?= e(site('phone')) ?></a><?php endif ?>
      <a class="btn btn-solid nav-cta" href="<?= e(url('contact')) ?>#formulaire">Demander un devis</a>
    </nav>

    <button type="button" class="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
  </div>
</header>

<main id="contenu">
<?= $content ?>
</main>

<footer class="foot">
  <div class="foot-strip" aria-hidden="true"></div>
  <div class="shell foot-grid">
    <div class="foot-id">
      <a class="brand brand-light" href="<?= e(url('home')) ?>">
        <img class="brand-mark" src="<?= e(asset('assets/img/logo-diamant.svg')) ?>" alt="" width="36" height="46" loading="lazy">
        <span class="brand-txt"><span class="brand-name">Sol <b>&amp;</b> ArtDéco</span></span>
      </a>
      <?= ce('commun.slogan', site('slogan'), 'p', ['class' => 'foot-slogan', 'data-label' => 'Slogan']) ?>
      <p class="foot-tag"><?= e(site('tagline')) ?></p>
      <?php if (site('area') !== '' || show_notes()): ?><p class="foot-tag">Zone d’intervention : <?= site_or_todo('area') ?></p><?php endif ?>
      <?= social_render('social-foot') ?>
    </div>
    <div>
      <h2 class="foot-h">Nous contacter</h2>
      <address>
        <?php if (site_address() !== ''): ?><?= e(site('street')) ?><br><?= e(trim(site('zip') . ' ' . site('city'))) ?><br><?php elseif (show_notes()): ?><span class="todo">Adresse à compléter</span><br><?php endif ?>
        <?php if (site('phone') !== ''): ?><a href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a><br><?php elseif (show_notes()): ?><span class="todo">Téléphone à compléter</span><br><?php endif ?>
        <?php if (site('email') !== ''): ?><a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a><?php elseif (show_notes()): ?><span class="todo">E-mail à compléter</span><?php endif ?>
      </address>
      <p><a class="lnk" href="<?= e(url('contact')) ?>#formulaire">Demander un devis</a></p>
    </div>
    <div>
      <h2 class="foot-h">Horaires</h2>
      <?= hours_table('hours hours-foot') ?>
    </div>
    <nav aria-label="Nos services">
      <h2 class="foot-h">Nos services</h2>
      <ul class="foot-links">
        <?php foreach ($svcs as $k => $s): ?><li><a href="<?= e(url($k)) ?>"><?= e($s['name']) ?></a></li><?php endforeach ?>
      </ul>
    </nav>
    <nav aria-label="Pied de page">
      <h2 class="foot-h">Le site</h2>
      <ul class="foot-links">
        <li><a href="<?= e(url('home')) ?>">Accueil</a></li>
        <li><a href="<?= e(url('moquette')) ?>#showroom">Showroom des teintes</a></li>
        <li><a href="<?= e(url('realisations')) ?>">Nos réalisations</a></li>
        <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
      </ul>
    </nav>
  </div>
  <div class="shell foot-base">
    <p>© <?= date('Y') ?> <?= e(site('name')) ?></p>
    <p class="foot-legal">
      <a href="<?= e(url('mentions')) ?>">Mentions légales</a>
      <a href="<?= e(url('confidentialite')) ?>">Confidentialité</a>
    </p>
  </div>
</footer>

<div class="lb" data-lb hidden role="dialog" aria-modal="true" aria-label="Visionneuse de photos">
  <button type="button" class="lb-x" data-lb-close aria-label="Fermer">×</button>
  <button type="button" class="lb-nav lb-prev" data-lb-prev aria-label="Photo précédente"><svg viewBox="0 0 28 16" aria-hidden="true"><path d="M27 8H2M8 1 1 8l7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
  <figure class="lb-fig"><img alt="" data-lb-img><figcaption data-lb-cap></figcaption></figure>
  <button type="button" class="lb-nav lb-next" data-lb-next aria-label="Photo suivante"><svg viewBox="0 0 28 16" aria-hidden="true"><path d="M1 8h25M20 1l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
</div>

<?php if (show_notes()): ?><p class="preprod" aria-hidden="true">Préproduction · non indexée</p>
<?php endif ?>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/site.js')) ?>"></script>
<?php if (edit_mode()): ?>
<link rel="stylesheet" href="<?= e(asset('css/editor.css')) ?>">
<script type="application/json" id="edit-data"><?= json_encode(edit_payload(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/editor.js')) ?>"></script>
<?php endif ?>
</body>
</html>
