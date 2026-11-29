<section class="adm-card">
  <h1>Mot de passe oublié</h1>
  <?php if ($sent): ?>
    <p class="notice" role="status">Si cette adresse correspond à celle de l’administration, un e-mail vient d’être envoyé avec un lien valable 30 minutes. Pensez à vérifier les courriers indésirables.</p>
    <?php if ($devLink): ?>
      <p class="hint">Mode développement : l’e-mail n’est pas réellement envoyé, voici le lien :</p>
      <p class="devlink"><a class="lnk" href="<?= e($devLink) ?>"><?= e($devLink) ?></a></p>
    <?php endif ?>
  <?php else: ?>
    <p class="hint">Saisissez l’adresse e-mail de l’administration pour recevoir un lien de réinitialisation.</p>
    <form method="post">
      <?= csrf_field() ?>
      <label>Adresse e-mail<input type="email" name="email" required autofocus autocomplete="email"></label>
      <button class="btn" type="submit">Envoyer le lien</button>
      <p class="err" role="alert"><?= e($err) ?></p>
    </form>
  <?php endif ?>
  <p class="hint"><a class="lnk" href="/admin/">Retour à la connexion</a></p>
</section>
