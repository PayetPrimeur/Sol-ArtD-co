<?php partial('page_head', [
    'eyebrow'   => 'Contact & devis',
    'h1_slot'   => 'contact.hero_title',
    'lead_slot' => 'contact.intro',
    'short'     => true,
]); ?>
<section class="shell contact-grid">
  <div class="contact-info reveal">
    <h2>Coordonnées</h2>
    <address>
      <strong><?= e(site('name')) ?></strong><br>
      <?php if (site_address() !== ''): ?><?= e(site('street')) ?><br><?= e(trim(site('zip') . ' ' . site('city'))) ?><?php elseif (!is_production()): ?><span class="todo">Adresse à compléter</span><?php endif ?>
    </address>
    <p>
      <?php if (site('phone') !== ''): ?><a class="lnk big" href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a><br><?php elseif (!is_production()): ?><span class="todo">Téléphone à compléter</span><br><?php endif ?>
      <?php if (site('email') !== ''): ?><a class="lnk" href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a><?php elseif (!is_production()): ?><span class="todo">E-mail à compléter</span><?php endif ?>
    </p>
    <?php if (site('hours') !== '' || !is_production()): ?><p class="muted"><?= site_or_todo('hours', 'Horaires à compléter') ?></p><?php endif ?>
    <?php if (site('area') !== '' || !is_production()): ?><p><strong>Zone d’intervention</strong><br><?= site_or_todo('area') ?></p><?php endif ?>
    <?php if ($tips = c_lines('contact.tips')): ?>
    <div class="tips">
      <h2>Pour un devis rapide</h2>
      <ul <?= c_wrap_attrs('contact.tips', 'checks') ?>><?php foreach ($tips as $tp): ?><li><?= c_inline($tp) ?></li><?php endforeach ?></ul>
    </div>
    <?php endif ?>
    <?= social_render('social-inline') ?>
  </div>
  <div class="contact-form reveal" id="formulaire">
    <h2>Votre demande</h2>
    <?php require __DIR__ . '/_contact_form.php'; ?>
  </div>
</section>

<?php if (site_address() !== ''): ?>
<section class="find find-contact" id="acces">
  <div class="shell">
    <?php partial('map', ['class' => 'map-wide']); ?>
  </div>
</section>
<?php endif ?>
