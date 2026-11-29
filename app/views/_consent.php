<?php /** @var array $f @var array $er */ ?>
<label class="consent">
  <input type="checkbox" name="consent" value="1" required<?= ($f['consent'] ?? '') === '1' ? ' checked' : '' ?>>
  <span>J’ai lu et j’accepte la <a href="<?= e(url('confidentialite')) ?>" target="_blank" rel="noopener">politique de confidentialité</a>. Mes données serviront uniquement à répondre à ma demande. *</span>
  <?php if (isset($er['consent'])): ?><span class="form-err"><?= e($er['consent']) ?></span><?php endif ?>
</label>
