<h1>Photos et fichiers</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Photos : JPG, PNG ou WebP, 8 Mo maximum. Elles sont automatiquement redimensionnées et nettoyées (les informations cachées des fichiers sont supprimées). Utilisez uniquement de vraies photos de vos chantiers dont vous détenez les droits. Tant qu’aucune photo n’est envoyée, le site affiche celle fournie avec le site.</p>
<?php foreach ($groups as $group => $items): ?>
<section class="adm-sec">
  <h2><?= e($group) ?></h2>
  <div class="media-grid">
    <?php foreach ($items as $slot => [$label, $kind]): $f = $map[$slot] ?? null; ?>
    <div class="media-card" id="m-<?= e($slot) ?>">
      <div class="media-prev">
        <?php if ($f && $kind !== 'pdf'): ?><img src="<?= e(image_url($f, true)) ?>" alt="">
        <?php elseif (!$f && isset(media_defaults()[$slot])): ?><img src="<?= e(media_defaults()[$slot]) ?>" alt=""><span class="rtag">Photo fournie avec le site</span>
        <?php elseif ($f): ?><a class="lnk" href="/uploads/<?= e($f) ?>" target="_blank" rel="noopener">Voir le PDF</a>
        <?php else: ?><span class="muted">Aucun fichier</span><?php endif ?>
      </div>
      <p><strong><?= e($label) ?></strong></p>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?><input type="hidden" name="slot" value="<?= e($slot) ?>">
        <input type="file" name="file" required accept="<?= $kind === 'pdf' ? 'application/pdf,.pdf' : 'image/jpeg,image/png,image/webp' ?>">
        <button class="btn" type="submit"><?= $f ? 'Remplacer' : 'Envoyer' ?></button>
      </form>
      <?php if ($f): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="slot" value="<?= e($slot) ?>"><button class="btn del" name="do" value="delete" type="submit" data-confirm="Retirer ce fichier ?">Retirer</button></form>
      <?php endif ?>
    </div>
    <?php endforeach ?>
  </div>
</section>
<?php endforeach ?>
