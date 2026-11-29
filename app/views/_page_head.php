<?php /** @var string $eyebrow @var string $h1 */
$photo = !empty($bg);
$src = $photo ? media_url($bg) : null;
?>
<section class="phead<?= $photo && $src !== null ? ' phead-photo' : '' ?><?= !empty($short) ? ' phead-short' : '' ?>">
  <?php if ($photo && $src !== null): ?>
  <div class="phead-bg" aria-hidden="true"><img src="<?= e($src) ?>" alt="" fetchpriority="high" decoding="async" data-par></div>
  <?php if (media_is_illustration($bg)): ?><span class="illus illus-corner">Visuel d’illustration</span><?php endif ?>
  <?php endif ?>
  <?php if (!empty($ghost)): ?><span class="ghost" aria-hidden="true"><?= e($ghost) ?></span><?php endif ?>
  <div class="shell phead-in">
    <?php if (!empty($crumb)): ?><nav class="crumbs reveal" aria-label="Fil d’Ariane"><a href="<?= e(url('home')) ?>">Accueil</a><span aria-hidden="true">/</span><?= $crumb ?></nav><?php endif ?>
    <p class="eyebrow<?= $photo && $src !== null ? ' eyebrow-light' : '' ?> reveal"><span><?= e($eyebrow) ?></span></p>
    <?php if (!empty($h1_slot)): ?><?= cx('h1', $h1_slot, ['class' => 'reveal']) ?><?php else: ?><h1 class="reveal"><?= $h1 ?></h1><?php endif ?>
    <?php if (!empty($lead_slot)): ?><?= cx('p', $lead_slot, ['class' => 'phead-lead reveal']) ?><?php elseif (!empty($lead)): ?><p class="phead-lead reveal"><?= e($lead) ?></p><?php endif ?>
    <?php if (!empty($ctas)): ?>
    <div class="ctas reveal">
      <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ($photo && $src !== null ? ' btn-light' : ' btn-solid') : ($photo && $src !== null ? ' btn-ghost' : '') ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
    <?php endif ?>
  </div>
</section>
