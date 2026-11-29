<?php /** @var ?string $title_slot @var ?string $text_slot */ $src = media_url($bg ?? 'bandeau-fond', true); ?>
<section class="band">
  <div class="shell band-in">
    <?php if ($src !== null): ?><div class="band-ph reveal" aria-hidden="true"><img src="<?= e($src) ?>" alt="" loading="lazy" decoding="async"></div><?php endif ?>
    <div class="band-copy">
    <p class="eyebrow reveal"><span><?= e($eyebrow ?? 'Demande de devis') ?></span></p>
    <?php if (!empty($title_slot)): ?><?= cx('h2', $title_slot, ['class' => 'reveal']) ?><?php else: ?><h2 class="reveal"><?= $title ?? 'Un projet ? <em>Parlons-en.</em>' ?></h2><?php endif ?>
    <?php if (!empty($text_slot)): ?><?= cx('p', $text_slot, ['class' => 'reveal']) ?><?php elseif (!empty($text)): ?><p class="reveal"><?= e($text) ?></p><?php endif ?>
    <div class="ctas reveal">
      <?php foreach ($ctas ?? [['Demander un devis', url('contact') . '#formulaire'], ['Voir nos réalisations', url('realisations')]] as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-dark' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
    </div>
  </div>
</section>
