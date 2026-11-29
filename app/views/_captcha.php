<?php /** @var array $er */ $cap = captcha_new(); ?>
<fieldset class="captcha">
  <legend>Question anti-spam : combien font <?= (int)$cap['a'] ?> + <?= (int)$cap['b'] ?> ? *</legend>
  <input type="hidden" name="cq" value="<?= e($cap['token']) ?>">
  <div class="captcha-opts">
    <?php foreach ($cap['options'] as $o): ?>
    <label><input type="radio" name="cans" value="<?= (int)$o ?>" required><span><?= (int)$o ?></span></label>
    <?php endforeach ?>
  </div>
  <?php if (isset($er['captcha'])): ?><span class="form-err"><?= e($er['captcha']) ?></span><?php endif ?>
</fieldset>
