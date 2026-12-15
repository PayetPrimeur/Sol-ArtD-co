<?php
$key = 'moquette';
$s = service($key);
$tts = teintes();
$fams = teinte_families();
$init = isset($tts[$_GET['teinte'] ?? '']) ? (string)$_GET['teinte'] : 'azur';
$srData = [];
foreach ($tts as $slug => [$name, $fam, $avg]) $srData[$slug] = ['n' => $name, 'f' => $fams[$fam], 'c' => $avg, 'u' => teinte_url($slug), 't' => teinte_url($slug, true)];
$motifs = [
    'aucun'   => ['Aucun', '<rect x="3" y="5" width="18" height="14"/>'],
    'vague'   => ['Vague', '<rect x="3" y="5" width="18" height="14"/><path d="M6 17c3-1 4-9 7-9s3 5 5 5" stroke-width="2.4"/>'],
    'bandes'  => ['Bandes', '<rect x="3" y="5" width="18" height="14"/><path d="M3 10h18M3 14h18" stroke-width="2"/>'],
    'eventail'=> ['Éventail Art déco', '<rect x="3" y="5" width="18" height="14"/><path d="M7 19a5 5 0 0 1 10 0M12 19v-5M8.5 15.5 12 19l3.5-3.5"/>'],
    'losanges'=> ['Losanges', '<rect x="3" y="5" width="18" height="14"/><path d="M8 12l2.5-3 2.5 3-2.5 3zM13.5 12l2.5-3 2.5 3-2.5 3z"/>'],
];
partial('page_head', [
    'eyebrow'   => $s['kicker'],
    'h1_slot'   => 'moquette.hero_title',
    'lead_slot' => 'moquette.hero_lead',
    'bg'        => $s['hero'],
    'alt'       => $s['name'],
    'ctas'      => [['Composer mon sol', '#showroom'], ['Demander un devis', url('contact') . '?sujet=moquette#formulaire']],
]);
?>
<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'moquette-intro', 'alt' => 'Escalier extérieur en moquette de pierre', 'ratio' => '4/5', 'zoom' => true, 'big' => true]); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => 'Le revêtement', 'slot' => 'moquette.intro_title']); ?>
      <?= cp('moquette.intro_text', ['class' => 'prose prose-lg reveal']) ?>
      <?php if ($pts = c_lines('moquette.points')): ?>
      <ul <?= c_wrap_attrs('moquette.points', 'checks reveal') ?>><?php foreach ($pts as $p): ?><li><?= c_inline($p) ?></li><?php endforeach ?></ul>
      <?php endif ?>
    </div>
  </div>
</section>

<section class="sr" id="showroom" aria-labelledby="sr-t">
  <div class="shell">
    <div class="sr-head">
      <header class="sec-head">
        <p class="eyebrow reveal"><span>Showroom · <?= count($tts) ?> teintes</span></p>
        <?= cx('h2', 'moquette.showroom_title', ['class' => 'reveal', 'id' => 'sr-t']) ?>
      </header>
      <?= cp('moquette.showroom_text', ['class' => 'prose reveal']) ?>
    </div>

    <div class="sr-app" data-sr data-init="<?= e($init) ?>" data-photos="<?= e(json_encode(['allee' => asset('assets/photos/moquette-allee-garage.webp'), 'entree' => asset('assets/photos/moquette-entree-avant.webp'), 'piscine' => asset('assets/photos/moquette-piscine.webp')], JSON_UNESCAPED_SLASHES)) ?>">
      <script type="application/json" data-sr-data><?= json_encode($srData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

      <div class="sr-stage">
        <div class="sr-scenes" role="tablist" aria-label="Choisir une scène">
          <button type="button" role="tab" data-scene="allee" aria-selected="true">Allée de garage</button>
          <button type="button" role="tab" data-scene="entree" aria-selected="false">Entrée</button>
          <button type="button" role="tab" data-scene="piscine" aria-selected="false">Plage de piscine</button>
          <button type="button" role="tab" data-scene="escalier" aria-selected="false">Escalier</button>
          <button type="button" role="tab" data-scene="plan" aria-selected="false">Vue de dessus</button>
        </div>
        <div class="sr-view" data-sr-view>
          <img class="sr-photo" data-sr-photo alt="" decoding="async">
          <canvas class="sr-canvas" data-sr-canvas aria-hidden="true"></canvas>
          <span class="sr-busy" data-sr-busy hidden>Pose de la moquette…</span>
          <p class="sr-cap" aria-live="polite" data-sr-cap></p>
        </div>
        <p class="sr-note">Rendu indicatif : le sol est recomposé grain par grain à partir des couleurs de nos échantillons réels ; l’affichage dépend de votre écran. Nous vous présentons les échantillons lors de la visite.</p>
      </div>

      <div class="sr-panel">
        <div class="sr-roles" role="group" aria-label="Je choisis la teinte du…">
          <button type="button" class="sr-role" data-role="fond" aria-pressed="true"><span class="sr-chip" data-chip="fond"></span><span><small>Fond</small><b data-label="fond">—</b></span></button>
          <button type="button" class="sr-role" data-role="bord" aria-pressed="false"><span class="sr-chip" data-chip="bord"></span><span><small>Bordure</small><b data-label="bord">—</b></span></button>
          <button type="button" class="sr-role" data-role="motif" aria-pressed="false"><span class="sr-chip" data-chip="motif"></span><span><small>Motif</small><b data-label="motif">—</b></span></button>
        </div>

        <div class="sr-opts">
          <label class="sr-toggle"><input type="checkbox" data-opt="bord" checked> Bordure contrastée</label>
          <div class="sr-motifs" role="group" aria-label="Motif d’incrustation">
            <?php foreach ($motifs as $mk => [$ml, $ico]): ?>
            <button type="button" data-motif="<?= e($mk) ?>" aria-pressed="<?= $mk === 'vague' ? 'true' : 'false' ?>" title="<?= e($ml) ?>"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.3"><?= $ico ?></svg><span><?= e($ml) ?></span></button>
            <?php endforeach ?>
          </div>
        </div>

        <div class="sr-fams" role="group" aria-label="Filtrer le nuancier">
          <button type="button" data-fam="" aria-pressed="true">Toutes</button>
          <?php foreach ($fams as $fk => $fl): ?><button type="button" data-fam="<?= e($fl) ?>" aria-pressed="false"><?= e($fl) ?></button><?php endforeach ?>
        </div>

        <ul class="sr-grid" aria-label="Nuancier">
          <?php foreach ($tts as $slug => [$name, $fam]): ?>
          <li data-fam-of="<?= e($fams[$fam]) ?>"><button type="button" class="sr-sw" data-teinte="<?= e($slug) ?>" aria-pressed="false">
            <span class="sr-sw-img" style="background-image:url(<?= e(teinte_url($slug, true)) ?>)"></span><span class="sr-sw-n"><?= e($name) ?></span>
          </button></li>
          <?php endforeach ?>
        </ul>

        <figure class="sr-zoom" data-sr-zoom>
          <span class="sr-zoom-img" data-zoom-img></span>
          <figcaption><small data-zoom-fam></small><b data-zoom-name></b><a class="lnk" href="#" data-zoom-full target="_blank" rel="noopener">Voir l’échantillon en grand</a></figcaption>
        </figure>

        <a class="btn btn-solid sr-cta" data-sr-cta href="<?= e(url('contact')) ?>?sujet=moquette#formulaire">Demander un devis avec cette composition</a>
      </div>
    </div>
  </div>
</section>

<?php if ($offers = c_pairs('moquette.offers')): $imgs = ['moquette-allee', 'real-terrasse', 'real-escalier', 'moquette-piscine']; ?>
<section class="offers">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'Usages', 'slot' => 'moquette.uses_title']); ?>
    <div <?= c_wrap_attrs('moquette.offers', 'use-grid') ?>>
      <?php foreach ($offers as $n => [$t, $x]): ?>
      <article class="use reveal">
        <?php if (isset($imgs[$n])) partial('photo', ['slot' => $imgs[$n], 'alt' => strip_tags(c_inline($t)), 'ratio' => '4/3', 'zoom' => true, 'group' => 'usages']); ?>
        <div class="use-b"><h3><?= c_inline($t) ?></h3><p><?= c_inline($x) ?></p></div>
      </article>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php $av = media_url('moquette-avant'); $ap = media_url('moquette-apres'); if ($av && $ap): ?>
<section class="ba-sec">
  <div class="shell ba-in">
    <div class="ba-copy">
      <?php partial('sec_head', ['eyebrow' => 'Avant / après', 'tslot' => 'moquette.ba_title', 'title' => '**Rénover** *sans démolir.*']); ?>
      <?= ce('moquette.ba_text', 'Posée sur un béton existant, la moquette de pierre transforme une entrée fatiguée en accès lumineux et chaleureux. Faites glisser le curseur pour comparer.', 'div', ['class' => 'prose reveal', 'data-label' => 'Texte de l’avant / après'], 'text') ?>
      <?php if (media_is_illustration('moquette-avant')): ?><p class="muted small reveal">Visuel d’illustration.</p><?php endif ?>
    </div>
    <div class="ba reveal" data-ba style="--pos:50%">
      <img src="<?= e($ap) ?>" alt="Après : entrée en moquette de pierre beige" loading="lazy" decoding="async">
      <div class="ba-before"><img src="<?= e($av) ?>" alt="Avant : entrée en béton brut" loading="lazy" decoding="async"></div>
      <span class="ba-lbl ba-l">Avant</span><span class="ba-lbl ba-r">Après</span>
      <span class="ba-handle" aria-hidden="true"></span>
      <input class="ba-range" type="range" min="0" max="100" value="50" aria-label="Comparer avant et après">
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($steps = c_pairs('moquette.steps')): ?>
<section class="process">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => 'La pose', 'tslot' => 'moquette.steps_title', 'title' => '**Étape** *par étape.*']); ?>
    <ol <?= c_wrap_attrs('moquette.steps', 'proc reveal') ?>>
      <?php foreach ($steps as $n => [$t, $x]): ?><li><span class="proc-n"><?= sprintf('%02d', $n + 1) ?></span><b><?= c_inline($t) ?></b><span><?= c_inline($x) ?></span></li><?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<?php partial('faq', ['slot' => 'moquette.faq']); ?>
<?php partial('cta_band', ['bg' => 'real-terrasse', 'tslot' => 'moquette.cta_title', 'xslot' => 'moquette.cta_text', 'title' => 'Votre sol en *moquette de pierre* ?', 'text' => 'Composez votre sol dans le showroom, puis envoyez-nous votre demande : nous revenons vers vous avec les échantillons.', 'ctas' => [['Demander un devis', url('contact') . '?sujet=moquette#formulaire'], ['Revenir au showroom', '#showroom']]]); ?>
