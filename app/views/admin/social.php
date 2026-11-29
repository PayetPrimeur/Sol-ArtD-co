<div class="bar"><h1>Réseaux sociaux</h1><a class="btn" href="/" target="_blank" rel="noopener">Voir le site</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Collez l’adresse de votre page pour chaque réseau. Les réseaux renseignés s’affichent automatiquement sous forme d’icônes dans l’en-tête et dans le pied de page du site ; laissez un champ vide pour ne pas afficher le réseau.</p>
<form method="post" class="text-form">
  <?= csrf_field() ?>
  <?php foreach ($nets as $k => $n): ?>
  <div class="text-row">
    <label><span><?= e($n['label']) ?></span>
      <input type="text" name="url[<?= e($k) ?>]" maxlength="250" inputmode="url" placeholder="https://www.<?= e($n['hosts'][0]) ?>/votre-page" value="<?= e($old[$k] ?? $cur[$k]) ?>">
    </label>
    <?php if (isset($errors[$k])): ?><p class="err" role="alert"><?= e($errors[$k]) ?></p><?php endif ?>
  </div>
  <?php endforeach ?>
  <div><button class="btn btn-save" type="submit">Enregistrer</button></div>
</form>
