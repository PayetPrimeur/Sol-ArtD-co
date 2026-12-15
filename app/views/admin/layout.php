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
<body class="adm">
<header class="adm-top">
  <div class="shell">
    <strong class="adm-brand"><img src="/assets/img/logo-diamant.svg" alt="" width="30" height="38"><?= e(site('name')) ?> · Administration</strong>
    <?php if ($logged): ?>
    <nav aria-label="Administration">
      <a href="/admin/">Tableau de bord</a>
      <a href="/?edit=1">Modifier mon site</a>
      <a href="/admin/coordonnees.php">Coordonnées</a>
      <a href="/admin/photos.php">Toutes les photos</a>
      <a href="/admin/messages.php">Messages<?= $newMsg > 0 ? ' (' . $newMsg . ')' : '' ?></a>
      <a href="/admin/reseaux.php">Réseaux</a>
      <a href="/admin/securite.php">Sécurité</a>
      <a href="/" target="_blank" rel="noopener">Voir le site</a>
      <form method="post" action="/admin/deconnexion.php"><?= csrf_field() ?><button class="btn" type="submit">Déconnexion</button></form>
    </nav>
    <?php endif ?>
  </div>
</header>
<main class="shell adm-in">
<?= $content ?>
</main>
<script nonce="<?= CSP_NONCE ?>">
document.addEventListener('submit',function(e){var m=e.target.getAttribute('data-confirm-form');if(m&&!confirm(m))e.preventDefault()});
document.addEventListener('click',function(e){var b=e.target.closest('[data-confirm]');if(b&&!confirm(b.getAttribute('data-confirm')))e.preventDefault()});
document.addEventListener('change',function(e){var i=e.target;if(i.type!=='file')return;var f=i.closest('[data-autosend]');if(!f||!i.files||!i.files[0])return;var t=f.querySelector('[data-pick-txt]');if(t)t.textContent='Envoi de « '+i.files[0].name.slice(0,28)+' »…';f.classList.add('is-busy');f.submit()});
</script>
</body>
</html>
