<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Administration · <?= e(site('name')) ?></title>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
</head>
<body class="adm<?= $logged ? ' adm-app' : ' adm-guest' ?>">
<?php if ($logged):
  $here = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
  $ico = static fn(string $d): string => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
  $I = [
    'home'  => '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
    'edit'  => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13.5 6.5l4 4"/>',
    'photo' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 8"/>',
    'pin'   => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'share' => '<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="m8.2 10.8 7.6-3.6M8.2 13.2l7.6 3.6"/>',
    'mail'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'lock'  => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
    'out'   => '<path d="M14 4h5v16h-5"/><path d="M10 8l-4 4 4 4M6 12h10"/>',
    'eye'   => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
  ];
  $nav = [
    'Mon site'   => [['/?edit=1', 'Modifier mon site', 'edit', '', true], ['/admin/photos.php', 'Toutes les photos', 'photo', 'photos.php', false]],
    'Entreprise' => [['/admin/coordonnees.php', 'Coordonnées & horaires', 'pin', 'coordonnees.php', false], ['/admin/reseaux.php', 'Réseaux sociaux', 'share', 'reseaux.php', false]],
    'Clients'    => [['/admin/messages.php', 'Messages & devis', 'mail', 'messages.php', false]],
    'Compte'     => [['/admin/securite.php', 'Sécurité', 'lock', 'securite.php', false]],
  ];
?>
<input type="checkbox" id="adm-menu" class="adm-menu-cb" hidden>
<header class="adm-mtop">
  <a class="adm-brand" href="/admin/"><img src="/assets/img/logo-diamant.svg" alt="" width="26" height="33"><span><i>Sol <b>&amp;</b> ArtDéco</i></span></a>
  <label for="adm-menu" class="adm-burger" aria-label="Ouvrir le menu"><span></span><span></span><span></span></label>
</header>
<aside class="adm-nav" aria-label="Administration">
  <a class="adm-brand" href="/admin/"><img src="/assets/img/logo-diamant.svg" alt="" width="30" height="38"><span><i>Sol <b>&amp;</b> ArtDéco</i><small>Administration</small></span></a>
  <nav>
    <a class="nav-i<?= $here === 'index.php' ? ' on' : '' ?>" href="/admin/"><?= $ico($I['home']) ?><span>Tableau de bord</span></a>
    <?php foreach ($nav as $group => $items): ?>
    <p class="nav-g"><?= e($group) ?></p>
    <?php foreach ($items as [$href, $label, $icon, $file, $main]): ?>
    <a class="nav-i<?= $main ? ' nav-main' : '' ?><?= $file !== '' && $here === $file ? ' on' : '' ?>" href="<?= e($href) ?>"><?= $ico($I[$icon]) ?><span><?= e($label) ?></span><?php if ($icon === 'mail' && $newMsg > 0): ?><em class="nav-badge"><?= (int)$newMsg ?></em><?php endif ?></a>
    <?php endforeach ?>
    <?php endforeach ?>
  </nav>
  <div class="nav-foot">
    <a class="nav-i" href="/" target="_blank" rel="noopener"><?= $ico($I['eye']) ?><span>Voir le site</span></a>
    <form method="post" action="/admin/deconnexion.php"><?= csrf_field() ?><button class="nav-i" type="submit"><?= $ico($I['out']) ?><span>Déconnexion</span></button></form>
  </div>
</aside>
<label for="adm-menu" class="adm-scrim" aria-hidden="true"></label>
<main class="adm-main-wrap"><div class="adm-in">
<?= $content ?>
</div></main>
<?php else: ?>
<main class="adm-guest-in">
  <a class="adm-brand adm-brand-lg" href="/"><img src="/assets/img/logo-diamant.svg" alt="" width="44" height="56"><span><i>Sol <b>&amp;</b> ArtDéco</i></span></a>
<?= $content ?>
</main>
<?php endif ?>
<script nonce="<?= CSP_NONCE ?>">
document.addEventListener('submit',function(e){var m=e.target.getAttribute('data-confirm-form');if(m&&!confirm(m))e.preventDefault()});
document.addEventListener('click',function(e){var b=e.target.closest('[data-confirm]');if(b&&!confirm(b.getAttribute('data-confirm')))e.preventDefault()});
document.addEventListener('change',function(e){var i=e.target;if(i.type!=='file')return;var f=i.closest('[data-autosend]');if(!f||!i.files||!i.files[0])return;var t=f.querySelector('[data-pick-txt]');if(t)t.textContent='Envoi de « '+i.files[0].name.slice(0,28)+' »…';f.classList.add('is-busy');f.submit()});
</script>
</body>
</html>
