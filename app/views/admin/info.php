<div class="bar"><h1>Coordonnées et horaires</h1><a class="btn" href="/contact/" target="_blank" rel="noopener">Voir la page contact</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Ces informations s’affichent partout sur le site (en-tête, pied de page, page contact) et servent à Google pour vous situer. Renseignez au moins votre ville et votre zone d’intervention : c’est important pour être trouvé dans votre secteur.</p>
<form method="post" class="text-form">
  <?= csrf_field() ?>
  <?php foreach ($labels as $k => [$label, $type, $ph]): ?>
  <div class="text-row">
    <label><span><?= e($label) ?></span>
      <input type="<?= e($type) ?>" name="<?= e($k) ?>" maxlength="120" placeholder="Ex. : <?= e($ph) ?>" value="<?= e($cur[$k]) ?>">
    </label>
    <?php if (isset($errors[$k])): ?><p class="err" role="alert"><?= e($errors[$k]) ?></p><?php endif ?>
  </div>
  <?php endforeach ?>
  <fieldset class="hours-edit">
    <legend>Horaires d’ouverture</legend>
    <?php foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $i => $day): $row = $hours[$i] ?? ['', '', '', '', '']; $closed = ($row[3] ?? '') === ''; ?>
    <div class="hrow">
      <b><?= e($day) ?></b>
      <label class="inline"><input type="checkbox" name="closed[<?= $i ?>]" value="1"<?= $closed ? ' checked' : '' ?>> Fermé</label>
      <label class="inline">de <input type="time" name="open[<?= $i ?>]" value="<?= e($closed ? '09:00' : $row[3]) ?>"></label>
      <label class="inline">à <input type="time" name="close[<?= $i ?>]" value="<?= e($closed ? '18:00' : $row[4]) ?>"></label>
    </div>
    <?php endforeach ?>
    <?php if (isset($errors['hours'])): ?><p class="err" role="alert"><?= e($errors['hours']) ?></p><?php endif ?>
  </fieldset>
  <div><button class="btn btn-save" type="submit">Enregistrer</button></div>
</form>
