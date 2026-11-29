<?php /** @var string $eyebrow @var string $slot (titre) @var ?string $title */ ?>
<header class="sec-head<?= !empty($center) ? ' sec-head-c' : '' ?>">
  <?php if (!empty($eyebrow)): ?><p class="eyebrow<?= !empty($light) ? ' eyebrow-light' : '' ?> reveal"><span><?= e($eyebrow) ?></span></p><?php endif ?>
  <?php if (!empty($slot)): ?><?= cx('h2', $slot, ['class' => 'reveal']) ?><?php elseif (!empty($title)): ?><h2 class="reveal"><?= $title ?></h2><?php endif ?>
</header>
