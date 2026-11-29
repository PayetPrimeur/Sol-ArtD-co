<?php /** @var string $eyebrow @var string $h1 */
$src = !empty($bg) ? media_url($bg) : null;
?>
<section class="phead<?= $src !== null ? ' phead-photo' : '' ?>">
  <div class="phead-tex" aria-hidden="true"></div>
  <div class="shell phead-in">
    <div class="phead-copy">
      <?php if (!empty($crumb)): ?><nav class="crumbs reveal" aria-label="Fil d’Ariane"><a href="<?= e(url('home')) ?>">Accueil</a><span aria-hidden="true">/</span><?= $crumb ?></nav><?php endif ?>
      <p class="eyebrow eyebrow-light reveal"><span><?= e($eyebrow) ?></span></p>
      <?php if (!empty($h1_slot)): ?><?= cx('h1', $h1_slot, ['class' => 'reveal']) ?><?php else: ?><h1 class="reveal"><?= $h1 ?></h1><?php endif ?>
      <?php if (!empty($lead_slot)): ?><?= cx('p', $lead_slot, ['class' => 'phead-lead reveal']) ?><?php elseif (!empty($lead)): ?><p class="phead-lead reveal"><?= e($lead) ?></p><?php endif ?>
      <?php if (!empty($ctas)): ?>
      <div class="ctas reveal">
        <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-solid' : ' btn-ghost' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
      </div>
      <?php endif ?>
    </div>
    <?php if ($src !== null): ?>
    <div class="phead-media">
      <img src="<?= e($src) ?>" alt="" fetchpriority="high" decoding="async">
      <?php if (media_is_illustration($bg)): ?><span class="illus">Visuel d’illustration</span><?php endif ?>
    </div>
    <?php endif ?>
  </div>
</section>
