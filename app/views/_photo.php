<?php /** @var string $slot @var string $alt @var string $label @var ?string $ratio @var ?bool $zoom */
$src = media_url($slot, empty($big));
if ($src === null && is_production()) return;
$full = media_url($slot);
?>
<figure class="photo<?= $src === null ? ' photo-empty' : '' ?><?= !empty($class) ? ' ' . e($class) : '' ?>" style="--ratio:<?= e($ratio ?? '4/3') ?>">
  <?php if ($src !== null): ?>
  <?php if (!empty($zoom)): ?><a class="photo-zoom" href="<?= e($full) ?>" data-lb-item data-cap="<?= e($cap ?? $alt) ?>"<?= !empty($group) ? ' data-lb-group="' . e($group) . '"' : '' ?> aria-label="Agrandir : <?= e($alt) ?>"><?php endif ?>
  <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="<?= !empty($eager) ? 'eager' : 'lazy' ?>" decoding="async"<?= !empty($eager) ? ' fetchpriority="high"' : '' ?>>
  <?php if (!empty($zoom)): ?></a><?php endif ?>
  <?php if (media_is_illustration($slot)): ?><span class="illus">Visuel d’illustration</span><?php endif ?>
  <?php else: ?>
  <figcaption>Photo à fournir<span><?= e($label ?? $alt) ?></span></figcaption>
  <?php endif ?>
</figure>
