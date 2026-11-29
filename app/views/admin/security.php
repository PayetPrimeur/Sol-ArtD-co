<h1>Sécurité</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>

<section class="adm-card" style="max-width:520px;margin:0">
  <h2>Changer le mot de passe</h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="form" value="password">
    <label>Mot de passe actuel<input type="password" name="current" required autocomplete="current-password"></label>
    <label>Nouveau mot de passe (12 caractères minimum)<input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
    <label>Confirmer le nouveau mot de passe<input type="password" name="password2" required minlength="12" autocomplete="new-password"></label>
    <button class="btn" type="submit">Changer le mot de passe</button>
    <p class="err" role="alert"><?= e($errors['password']) ?></p>
  </form>
</section>

<section class="adm-card" style="max-width:520px;margin:0">
  <h2>Adresse e-mail de l’administration</h2>
  <p class="hint">Actuelle : <?= e($email) ?>. Elle reçoit le lien en cas de mot de passe oublié.</p>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="form" value="email">
    <label>Nouvelle adresse e-mail<input type="email" name="email" required autocomplete="email"></label>
    <label>Mot de passe actuel (pour confirmer)<input type="password" name="current" required autocomplete="current-password"></label>
    <button class="btn" type="submit">Changer l’adresse</button>
    <p class="err" role="alert"><?= e($errors['email']) ?></p>
  </form>
</section>
