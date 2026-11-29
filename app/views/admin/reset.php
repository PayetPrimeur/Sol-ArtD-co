<section class="adm-card">
  <h1>Nouveau mot de passe</h1>
  <?php if (!$valid): ?>
    <p class="err" role="alert">Ce lien n’est plus valable (expiré ou déjà utilisé).</p>
    <p class="hint"><a class="lnk" href="/admin/oubli.php">Faire une nouvelle demande</a></p>
  <?php else: ?>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
      <label>Nouveau mot de passe (12 caractères minimum)<input type="password" name="password" required minlength="12" autofocus autocomplete="new-password"></label>
      <label>Confirmer le mot de passe<input type="password" name="password2" required minlength="12" autocomplete="new-password"></label>
      <button class="btn" type="submit">Enregistrer</button>
      <p class="err" role="alert"><?= e($err) ?></p>
    </form>
  <?php endif ?>
</section>
