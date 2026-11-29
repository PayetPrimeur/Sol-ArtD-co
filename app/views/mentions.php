<?php $mail = (string)config('contact_email', '') ?: site('email'); ?>
<?php partial('page_head', [
    'eyebrow' => 'Informations légales',
    'h1'      => 'Mentions <em>légales.</em>',
    'ctas'    => [['Nous contacter', url('contact')], ['Retour à l’accueil', url('home')]],
]); ?>
<section class="shell legal">
  <h2>Éditeur du site</h2>
  <?php $lines = array_filter([
      'Siège social : '           => legal_or_todo('address'),
      'SIREN : '                  => legal_or_todo('siren'),
      'RCS / RM : '               => legal_or_todo('rcs'),
      'TVA intracommunautaire : ' => legal_or_todo('vat'),
      'Téléphone : '              => site('phone') !== '' ? e(site('phone')) : legal_or_todo('phone'),
      'E-mail : '                 => $mail !== '' ? '<a href="mailto:' . e($mail) . '">' . e($mail) . '</a>' : legal_or_todo('email'),
  ], fn($v) => $v !== ''); ?>
  <p>
    <strong><?= e(legal('company')) ?></strong><?php if (legal('form') !== ''): ?>, <?= e(legal('form')) ?><?php endif ?><?php if (legal('capital') !== ''): ?> — capital de <?= e(legal('capital')) ?><?php endif ?>
    <?php foreach ($lines as $k => $v): ?><br><?= e($k) ?><?= $v ?><?php endforeach ?>
  </p>

  <?php if (($dir = legal_or_todo('director')) !== ''): ?>
  <h2>Directeur de la publication</h2>
  <p><?= $dir ?></p>
  <?php endif ?>

  <?php if (legal('insurance') !== ''): ?>
  <h2>Assurance professionnelle</h2>
  <p><?= e(legal('insurance')) ?></p>
  <?php endif ?>

  <h2>Hébergeur</h2>
  <p>OVH SAS, 2 rue Kellermann, 59100 Roubaix, France — <a href="https://www.ovhcloud.com" rel="noopener" target="_blank">www.ovhcloud.com</a>.</p>

  <h2>Propriété intellectuelle</h2>
  <p>L’ensemble du contenu du site (textes, photographies, logos, mise en page) est la propriété de <?= e(legal('company')) ?> ou de ses partenaires et est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation ou diffusion, totale ou partielle, sans autorisation écrite préalable est interdite.</p>

  <h2>Responsabilité</h2>
  <p>Les informations présentées (descriptions des prestations, teintes du showroom, visuels d’illustration) sont données à titre indicatif. Le rendu des couleurs dépend de l’écran utilisé. Seul un devis écrit et signé engage l’entreprise.</p>

  <h2>Données personnelles</h2>
  <p>Le traitement de vos données est détaillé dans notre <a href="<?= e(url('confidentialite')) ?>">politique de confidentialité</a>.</p>

  <h2>Droit applicable</h2>
  <p>Le site est soumis au droit français. En cas de litige, les tribunaux français sont compétents.</p>
</section>
