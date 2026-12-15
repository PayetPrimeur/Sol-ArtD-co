<?php /** @var ?string $title_slot @var ?string $text_slot */ $src = media_url($bg ?? 'bandeau-fond', true); ?>
<section class="band">
  <div class="shell band-in">
    <?php if ($src !== null): ?><div class="band-ph reveal" aria-hidden="true"><img src="<?= e($src) ?>" alt="" loading="lazy" decoding="async"></div><?php endif ?>
    <div class="band-copy">
    <?= ce('commun.devis_eyebrow', 'Demande de devis', 'p', ['class' => 'eyebrow reveal', 'data-label' => 'Petit titre manuscrit']) ?>
    <?php if (!empty($title_slot)): ?><?= cx('h2', $title_slot, ['class' => 'reveal']) ?><?php else: ?><?= ce($tslot ?? 'commun.devis_title', $title ?? 'Un projet ? *Parlons-en.*', 'h2', ['class' => 'reveal', 'data-label' => 'Titre du bandeau devis']) ?><?php endif ?>
    <?php if (!empty($text_slot)): ?><?= cx('p', $text_slot, ['class' => 'reveal']) ?><?php else: ?><?= ce($xslot ?? 'commun.devis_text', $text ?? 'Décrivez-nous votre projet : nous revenons vers vous pour convenir d’une visite et établir votre devis.', 'p', ['class' => 'reveal', 'data-label' => 'Texte du bandeau devis']) ?><?php endif ?>
    <div class="ctas reveal">
      <?php foreach ($ctas ?? [['Demander un devis', url('contact') . '#formulaire'], ['Voir nos réalisations', url('realisations')]] as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-dark' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
    </div>
  </div>
</section>
