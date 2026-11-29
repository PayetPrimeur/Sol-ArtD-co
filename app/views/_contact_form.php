<?php if ($thanks): ?>
<p class="form-ok" role="status">Merci ! Votre demande est bien envoyée. Nous vous recontactons dans les meilleurs délais.</p>
<?php else: $f = $contact['form']; $er = $contact['errors']; ?>
<?php if (isset($er['_'])): ?><p class="form-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
<form method="post" action="<?= e(url('contact')) ?>#formulaire" class="form" novalidate>
  <input type="hidden" name="t" value="<?= e(form_token()) ?>">
  <div class="form-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="form-two">
    <label><span>Nom *</span>
      <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($f['name']) ?>">
      <?php if (isset($er['name'])): ?><span class="form-err"><?= e($er['name']) ?></span><?php endif ?></label>
    <label><span>E-mail *</span>
      <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>">
      <?php if (isset($er['email'])): ?><span class="form-err"><?= e($er['email']) ?></span><?php endif ?></label>
  </div>
  <div class="form-two">
    <label><span>Téléphone</span>
      <input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e($f['phone']) ?>">
      <?php if (isset($er['phone'])): ?><span class="form-err"><?= e($er['phone']) ?></span><?php endif ?></label>
    <label><span>Ville du chantier</span>
      <input type="text" name="city" maxlength="120" autocomplete="address-level2" value="<?= e($f['city']) ?>">
      <?php if (isset($er['city'])): ?><span class="form-err"><?= e($er['city']) ?></span><?php endif ?></label>
  </div>
  <label><span>Type de travaux</span>
    <select name="topic">
      <?php foreach (contact_topics() as $k => $lbl): ?><option value="<?= e((string)$k) ?>"<?= $f['topic'] === (string)$k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach ?>
    </select></label>
  <label><span>Votre projet *</span>
    <textarea name="message" rows="7" required maxlength="3000" placeholder="Type de travaux, surface approximative, état actuel du sol…"><?= e($f['message']) ?></textarea>
    <?php if (isset($er['message'])): ?><span class="form-err"><?= e($er['message']) ?></span><?php endif ?></label>
  <?php require __DIR__ . '/_consent.php'; ?>
  <?php require __DIR__ . '/_captcha.php'; ?>
  <div><button class="btn btn-solid" type="submit">Envoyer ma demande</button></div>
</form>
<?php endif ?>
