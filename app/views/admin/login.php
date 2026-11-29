<section class="adm-card">
  <h1>Espace privé</h1>
  <?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Mot de passe
      <input type="password" name="password" required autofocus autocomplete="current-password"></label>
    <button class="btn" type="submit">Entrer</button>
    <p class="err" role="alert"><?= e($err) ?></p>
  </form>
  <p class="hint"><a class="lnk" href="/admin/oubli.php">Mot de passe oublié ?</a></p>
</section>
