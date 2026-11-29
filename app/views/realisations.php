<?php
$svcs = services();
$reals = realisations();
$sel = isset($svcs[$_GET['service'] ?? '']) ? (string)$_GET['service'] : '';
partial('page_head', [
    'eyebrow'   => 'Chantiers',
    'h1_slot'   => 'realisations.hero_title',
    'lead_slot' => 'realisations.hero_lead',
    'bg'        => 'realisations-hero',
    'short'     => true,
    'ctas'      => [['Demander un devis', url('contact') . '#formulaire']],
]);
?>
<section class="reals" data-filter>
  <div class="shell">
    <div class="chips" role="group" aria-label="Filtrer par service">
      <button type="button" data-f="" aria-pressed="<?= $sel === '' ? 'true' : 'false' ?>">Tous les chantiers</button>
      <?php foreach ($svcs as $k => $s): ?><button type="button" data-f="<?= e($k) ?>" aria-pressed="<?= $sel === $k ? 'true' : 'false' ?>"><?= e($s['name']) ?></button><?php endforeach ?>
    </div>

    <?php foreach ($reals as $rk => $r): $n = count($r['steps']); ?>
    <article class="real" id="<?= e($rk) ?>" data-tags="<?= e(implode(' ', $r['services'])) ?>"<?= $sel !== '' && !in_array($sel, $r['services'], true) ? ' hidden' : '' ?>>
      <header class="real-head reveal">
        <p class="real-tags"><?php foreach ($r['services'] as $k): ?><a href="<?= e(url($k)) ?>"><?= e($svcs[$k]['name']) ?></a><?php endforeach ?></p>
        <h2><?= e($r['title']) ?></h2>
        <?php if ($r['place'] !== ''): ?><p class="muted"><?= e($r['place']) ?></p><?php endif ?>
        <p class="prose"><?= e($r['text']) ?></p>
        <?php if ($n > 1): ?><p class="real-count"><?= $n ?> étapes</p><?php endif ?>
      </header>
      <ol class="real-steps<?= $n === 1 ? ' real-one' : '' ?>">
        <?php foreach ($r['steps'] as $i => [$slot, $t, $x]): $src = media_url($slot, $n > 1); if ($src === null) continue; ?>
        <li class="reveal">
          <a class="real-ph" href="<?= e((string)media_url($slot)) ?>" data-lb-item data-lb-group="<?= e($rk) ?>" data-cap="<?= e(($n > 1 ? ($i + 1) . '. ' : '') . $t . ' — ' . $x) ?>" aria-label="Agrandir : <?= e($t) ?>">
            <img src="<?= e($src) ?>" alt="<?= e($r['title'] . ' — ' . $t) ?>" loading="lazy" decoding="async">
            <?php if ($n > 1): ?><span class="real-n"><?= sprintf('%02d', $i + 1) ?></span><?php endif ?>
          </a>
          <b><?= e($t) ?></b><span><?= e($x) ?></span>
        </li>
        <?php endforeach ?>
      </ol>
    </article>
    <?php endforeach ?>
    <p class="real-empty" data-empty hidden>Aucun chantier pour ce service pour le moment. <a class="lnk" href="<?= e(url('contact')) ?>#formulaire">Parlez-nous de votre projet</a>.</p>
  </div>
</section>
<?php partial('cta_band', []); ?>
