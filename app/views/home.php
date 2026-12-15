<?php
$svcs = services();
$tts  = teintes();
$m1 = media_url('home-mosaique-1');
$m2 = media_url('home-mosaique-2', true);
?>
<section class="hero">
  <div class="hero-tex" aria-hidden="true"></div>
  <div class="shell hero-in">
    <div class="hero-copy">
      <?= cx('p', 'home.hero_eyebrow', ['class' => 'eyebrow eyebrow-light reveal']) ?>
      <?= cx('h1', 'home.hero_title', ['class' => 'hero-title reveal']) ?>
      <?= cx('p', 'home.hero_text', ['class' => 'hero-lead reveal']) ?>
      <div class="ctas reveal">
        <a class="btn btn-solid" href="<?= e(url('contact')) ?>#formulaire">Demander un devis</a>
        <a class="btn btn-ghost" href="<?= e(url('moquette')) ?>#showroom">Ouvrir le showroom</a>
      </div>
    </div>
    <div class="hero-vis" aria-hidden="true">
      <?php if ($m1): ?><span class="hv-photo"><img src="<?= e($m1) ?>" alt="" fetchpriority="high" decoding="async"></span><?php endif ?>
      <?php if ($m2): ?><span class="hv-photo2"><img src="<?= e($m2) ?>" alt="" decoding="async"></span><?php endif ?>
      <span class="hv-diamond"><img src="<?= e(asset('assets/img/logo-diamant-photo.webp')) ?>" alt="" width="480" height="638" decoding="async"></span>
      <span class="hv-tag"><b>18</b>teintes de moquette de pierre</span>
    </div>
  </div>
  <div class="ribbon" aria-label="Nuancier de moquette de pierre">
    <div class="ribbon-track">
      <?php for ($pass = 0; $pass < 2; $pass++): foreach ($tts as $slug => [$name]): ?>
      <a class="rb" href="<?= e(url('moquette')) ?>?teinte=<?= e($slug) ?>#showroom"<?= $pass ? ' aria-hidden="true" tabindex="-1"' : '' ?>><span class="rb-dot" style="background-image:url(<?= e(teinte_url($slug, true)) ?>)"></span><?= e($name) ?></a>
      <?php endforeach; endfor ?>
    </div>
  </div>
</section>

<?php if ($marks = c_pairs('home.marks')): ?>
<section class="marks" aria-label="Repères">
  <div class="shell marks-in">
    <?php foreach ($marks as [$v, $l]): ?><div class="mark reveal"><b><?= e($v) ?></b><span><?= e($l) ?></span></div><?php endforeach ?>
  </div>
</section>
<?php endif ?>

<section class="svc" id="services">
  <div class="shell">
    <div class="svc-head">
      <?php partial('sec_head', ['eyebrow' => 'Nos services', 'slot' => 'home.services_title']); ?>
      <?= cp('home.services_text', ['class' => 'prose reveal']) ?>
    </div>
    <div class="svc-grid">
      <?php $i = 0; foreach ($svcs as $k => $s): $img = media_url($s['hero'], true); ?>
      <a class="svc-card reveal<?= $k === 'moquette' ? ' svc-card-lg' : '' ?>" href="<?= e(url($k)) ?>">
        <span class="svc-img"><?php if ($img): ?><img src="<?= e($img) ?>" alt="" loading="lazy" decoding="async"><?php endif ?></span>
        <span class="svc-body">
          <span class="svc-n"><?= sprintf('%02d', ++$i) ?></span>
          <span class="svc-ico"><?= service_icon($s['icon']) ?></span>
          <small><?= e($s['kicker']) ?></small>
          <b><?= e($s['name']) ?></b>
          <span class="svc-t"><?= e($s['menu']) ?></span>
          <span class="svc-go">Découvrir<svg viewBox="0 0 28 16" aria-hidden="true"><path d="M1 8h25M20 1l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></span>
        </span>
      </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="teaser" aria-labelledby="teaser-t">
  <div class="shell teaser-in">
    <div class="teaser-copy">
      <p class="eyebrow eyebrow-light reveal"><span>Showroom en ligne</span></p>
      <?= cx('h2', 'home.showroom_title', ['class' => 'reveal', 'id' => 'teaser-t']) ?>
      <?= cx('p', 'home.showroom_text', ['class' => 'reveal']) ?>
      <div class="ctas reveal">
        <a class="btn btn-light" href="<?= e(url('moquette')) ?>#showroom">Composer mon sol</a>
        <a class="btn btn-ghost" href="<?= e(url('moquette')) ?>">La moquette de pierre</a>
      </div>
    </div>
    <div class="mini reveal" data-mini>
      <?php $mini = ['azur', 'blanc-lez', 'rose', 'rouge-cardinal', 'pierre', 'noir']; ?>
      <div class="mini-floor" data-mini-floor style="background-image:url(<?= e(teinte_url($mini[0])) ?>)">
        <span class="mini-name" data-mini-name><?= e($tts[$mini[0]][0]) ?></span>
      </div>
      <div class="mini-sw" role="group" aria-label="Essayer une teinte">
        <?php foreach ($mini as $n => $slug): ?>
        <button type="button" class="sw" data-mini-sw="<?= e(teinte_url($slug)) ?>" data-name="<?= e($tts[$slug][0]) ?>" style="background-image:url(<?= e(teinte_url($slug, true)) ?>)" aria-label="<?= e($tts[$slug][0]) ?>"<?= $n === 0 ? ' aria-pressed="true"' : ' aria-pressed="false"' ?>></button>
        <?php endforeach ?>
        <a class="sw sw-more" href="<?= e(url('moquette')) ?>#showroom" aria-label="Voir les 18 teintes">+12</a>
      </div>
    </div>
  </div>
</section>

<section class="rteaser">
  <div class="shell">
    <div class="svc-head">
      <?php partial('sec_head', ['eyebrow' => 'Nos réalisations', 'slot' => 'home.real_title']); ?>
      <?= cp('home.real_text', ['class' => 'prose reveal']) ?>
    </div>
    <?php $bas = [
        ['renovation-sejour', 'ba-interieur', 'Rénovation d’un séjour', 'Du sol ragréé au carrelage effet bois posé', 'Revêtements de sols', '1400/1019'],
        ['amenagement-exterieur', 'ba-exterieur', 'Dalle béton extérieure', 'Du coulage à la dalle finie', 'Aménagements extérieurs', '1027/1400'],
    ]; ?>
    <p class="ba-hint reveal"><span aria-hidden="true">↔</span> Faites glisser le curseur sur les photos pour comparer avant et après.</p>
    <div class="ba-duo">
      <?php foreach ($bas as [$rk, $img, $t, $sub, $tags, $ratio]): ?>
      <figure class="ba-mod reveal">
        <div class="ba" data-ba style="--pos:50%;aspect-ratio:<?= e($ratio) ?>">
          <img src="<?= e(asset('assets/photos/' . $img . '-apres.webp')) ?>" alt="<?= e($t) ?> — après" loading="lazy" decoding="async">
          <div class="ba-before"><img src="<?= e(asset('assets/photos/' . $img . '-avant.webp')) ?>" alt="<?= e($t) ?> — avant" loading="lazy" decoding="async"></div>
          <span class="ba-lbl ba-l">Avant</span><span class="ba-lbl ba-r">Après</span>
          <span class="ba-handle" aria-hidden="true"></span>
          <input class="ba-range" type="range" min="0" max="100" value="50" aria-label="Comparer avant et après : <?= e($t) ?>">
        </div>
        <figcaption class="ba-cap">
          <small><?= e($tags) ?></small>
          <b><?= e($t) ?></b>
          <span><?= e($sub) ?></span>
          <a class="svc-go" href="<?= e(url('realisations')) ?>#<?= e($rk) ?>">Voir le chantier étape par étape<svg viewBox="0 0 28 16" aria-hidden="true"><path d="M1 8h25M20 1l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></a>
        </figcaption>
      </figure>
      <?php endforeach ?>
    </div>
    <p class="center reveal"><a class="btn" href="<?= e(url('realisations')) ?>">Toutes nos réalisations</a></p>
  </div>
</section>

<?php if ($steps = c_pairs('home.method_steps')): $mimg = media_url('home-methode', true); ?>
<section class="method">
  <div class="method-tex" aria-hidden="true"></div>
  <div class="shell">
    <div class="method-head">
      <?php partial('sec_head', ['eyebrow' => 'Notre méthode', 'slot' => 'home.method_title', 'light' => true]); ?>
      <?php if ($mimg): ?><div class="method-ph reveal"><img src="<?= e($mimg) ?>" alt="Pose de carrelage sur un sol ragréé" loading="lazy" decoding="async"></div><?php endif ?>
    </div>
    <ol <?= c_wrap_attrs('home.method_steps', 'proc proc-dark reveal') ?>>
      <?php foreach ($steps as $n => [$t, $x]): ?><li><span class="proc-n"><?= sprintf('%02d', $n + 1) ?></span><b><?= c_inline($t) ?></b><span><?= c_inline($x) ?></span></li><?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<?php partial('faq', ['slot' => 'home.faq']); ?>
<?php partial('cta_band', ['title_slot' => 'home.cta_title', 'text_slot' => 'home.cta_text']); ?>
