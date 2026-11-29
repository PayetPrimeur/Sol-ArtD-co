<section class="adm-card">
  <h1>Première configuration</h1>
  <p class="hint">Choisissez l’adresse e-mail et le mot de passe de l’administration. Ils ne seront connus de personne d’autre. Cette page disparaît dès que c’est fait.</p>
  <?php if (!$keyDefined): ?>
    <p class="err" role="alert">La clé d’installation n’est pas définie dans <code>app/config.php</code>.</p>
  <?php else: ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label>Clé d’installation (fournie par votre développeur)
      <input type="password" name="install_key" required autocomplete="off"></label>
    <label>Adresse e-mail (sert à réinitialiser le mot de passe)
      <input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email"></label>
    <label>Mot de passe (12 caractères minimum)
      <input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
    <label>Confirmer le mot de passe
      <input type="password" name="password2" required minlength="12" autocomplete="new-password"></label>
    <p class="hint">Conseil : une phrase de 4 mots ou plus, facile à retenir et difficile à deviner. Un gestionnaire de mots de passe est idéal.</p>
    <button class="btn" type="submit">Créer l’accès</button>
    <p class="err" role="alert"><?= e($err) ?></p>
  </form>
  <?php endif ?>
</section>
