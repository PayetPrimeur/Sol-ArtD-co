<?php /** @var string $eyebrow @var ?string $slot (titre géré dans data/pages.php) @var ?string $tslot + $title (titre libre, en **gras** / *manuscrit*) @var ?string $eslot */
$es = $eslot ?? (!empty($slot) ? $slot . '_eyebrow' : (!empty($tslot) ? $tslot . '_eyebrow' : null));
$ecls = 'eyebrow' . (!empty($light) ? ' eyebrow-light' : '') . ' reveal';
?>
<header class="sec-head<?= !empty($center) ? ' sec-head-c' : '' ?>">
  <?php if (!empty($eyebrow)): ?><?= $es ? ce($es, $eyebrow, 'p', ['class' => $ecls, 'data-label' => 'Petit titre manuscrit']) : '<p class="' . e($ecls) . '">' . e($eyebrow) . '</p>' ?><?php endif ?>
  <?php if (!empty($slot)): ?><?= cx('h2', $slot, ['class' => 'reveal']) ?><?php elseif (!empty($tslot)): ?><?= ce($tslot, (string)($title ?? ''), 'h2', ['class' => 'reveal', 'data-label' => 'Titre de section']) ?><?php elseif (!empty($title)): ?><h2 class="reveal"><?= $title ?></h2><?php endif ?>
</header>
