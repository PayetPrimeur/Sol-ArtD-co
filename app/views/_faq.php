<?php /** @var string $slot */ $items = c_faq($slot); if (!$items) return; ?>
<section <?= c_wrap_attrs($slot, 'faq') ?> aria-labelledby="faq-t">
  <div class="shell faq-in">
    <header class="sec-head faq-head">
      <p class="eyebrow reveal"><span>Questions fréquentes</span></p>
      <h2 id="faq-t" class="reveal"><strong>Vos questions</strong>, <em>nos réponses.</em></h2>
      <p class="faq-more reveal">Une autre question ? <a class="lnk" href="<?= e(url('contact')) ?>#formulaire">Écrivez-nous</a></p>
    </header>
    <div class="faq-list reveal">
      <?php foreach ($items as $n => [$q, $a]): ?>
      <details>
        <summary><span class="faq-n"><?= sprintf('%02d', $n + 1) ?></span><span class="faq-q"><?= c_inline($q) ?></span><span class="faq-plus" aria-hidden="true"></span></summary>
        <div class="faq-a"><p><?= nl2br(c_inline($a), false) ?></p></div>
      </details>
      <?php endforeach ?>
    </div>
  </div>
</section>
