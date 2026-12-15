<?php
/** @var string $key */
$s = service($key);
$others = array_diff_key(services(), [$key => true]);
$reals = array_filter(realisations(), fn($r) => in_array($key, $r['services'], true));
partial('page_head', [
    'eyebrow'   => $s['kicker'],
    'h1_slot'   => $key . '.hero_title',
    'lead_slot' => $key . '.hero_lead',
    'bg'        => $s['hero'],
    'alt'       => $s['name'],
    'ctas'      => [['Demander un devis', url('contact') . '?sujet=' . $key . '#formulaire'], ['Voir nos réalisations', url('realisations') . '?service=' . $key]],
]);
?>
<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => $key . '-intro', 'alt' => $s['name'], 'ratio' => '4/5', 'zoom' => true]); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => $s['name'], 'slot' => $key . '.intro_title']); ?>
      <?= cp($key . '.intro_text', ['class' => 'prose prose-lg reveal']) ?>
      <?php if ($pts = c_lines($key . '.points')): ?>
      <ul <?= c_wrap_attrs($key . '.points', 'checks reveal') ?>><?php foreach ($pts as $p): ?><li><?= c_inline($p) ?></li><?php endforeach ?></ul>
      <?php endif ?>
    </div>
  </div>
</section>

<?php if ($offers = c_pairs($key . '.offers')): ?>
<section class="offers">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'Ce que nous réalisons', 'slot' => $key . '.uses_title']); ?>
    <div <?= c_wrap_attrs($key . '.offers', 'offer-grid') ?>>
      <?php foreach ($offers as $n => [$t, $x]): ?>
      <article class="offer reveal"><span class="offer-n"><?= sprintf('%02d', $n + 1) ?></span><h3><?= c_inline($t) ?></h3><p><?= c_inline($x) ?></p></article>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($steps = c_pairs($key . '.steps')): ?>
<section class="process">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'Déroulement du chantier', 'tslot' => $key . '.steps_title', 'title' => '**Étape** *par étape.*']); ?>
    <ol <?= c_wrap_attrs($key . '.steps', 'proc reveal') ?>>
      <?php foreach ($steps as $n => [$t, $x]): ?><li><span class="proc-n"><?= sprintf('%02d', $n + 1) ?></span><b><?= c_inline($t) ?></b><span><?= c_inline($x) ?></span></li><?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<?php if ($reals): ?>
<section class="svc-reals">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'En images', 'tslot' => $key . '.gal_title', 'title' => '**Nos chantiers** *en ' . mb_strtolower($s['name']) . '.*']); ?>
    <div class="gal">
      <?php foreach ($reals as $rk => $r): foreach ($r['steps'] as $n => [$slot, $t]): ?>
      <?php partial('photo', ['slot' => $slot, 'alt' => $r['title'] . ' — ' . $t, 'cap' => $r['title'] . ' — ' . ($n + 1) . '. ' . $t, 'ratio' => '1/1', 'zoom' => true, 'group' => $key, 'class' => 'gal-item reveal']); ?>
      <?php endforeach; endforeach ?>
    </div>
    <p class="center reveal"><a class="btn" href="<?= e(url('realisations')) ?>?service=<?= e($key) ?>">Voir les chantiers en détail</a></p>
  </div>
</section>
<?php endif ?>

<?php partial('faq', ['slot' => $key . '.faq']); ?>

<section class="others">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'Nos autres services', 'tslot' => 'commun.others_title', 'title' => '**Un seul interlocuteur** *pour tout le chantier.*']); ?>
    <div class="oth-grid">
      <?php foreach ($others as $k => $o): ?>
      <a class="oth reveal" href="<?= e(url($k)) ?>"><span class="dd-ico"><?= service_icon($o['icon']) ?></span><span><b><?= e($o['name']) ?></b><small><?= e($o['menu']) ?></small></span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php partial('cta_band', ['tslot' => $key . '.cta_title', 'xslot' => $key . '.cta_text', 'title' => 'Votre projet de *' . mb_strtolower($s['name']) . '* ?', 'text' => 'Décrivez-nous votre projet : nous revenons vers vous pour une visite et un devis détaillé.', 'ctas' => [['Demander un devis', url('contact') . '?sujet=' . $key . '#formulaire'], ['Nous appeler', site('phone') !== '' ? phone_href(site('phone')) : url('contact')]]]); ?>
