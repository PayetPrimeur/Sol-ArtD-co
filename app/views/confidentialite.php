<?php $dpo = legal('dpo_email'); $mailto = $dpo !== '' ? '<a href="mailto:' . e($dpo) . '">' . e($dpo) . '</a>' : legal_or_todo('dpo_email'); ?>
<?php partial('page_head', [
    'eyebrow' => 'Vos données',
    'h1'      => 'Politique de <em>confidentialité.</em>',
    'ctas'    => [['Nous contacter', url('contact')], ['Retour à l’accueil', url('home')]],
]); ?>
<section class="shell legal">
  <p>Cette page explique simplement quelles données personnelles nous collectons, pourquoi, combien de temps nous les gardons et comment exercer vos droits, conformément au Règlement général sur la protection des données (RGPD).</p>

  <h2>Responsable du traitement</h2>
  <p><strong><?= e(legal('company')) ?></strong><?= legal_or_todo('address') !== '' ? ', ' . legal_or_todo('address') : '' ?><?= $mailto !== '' ? ' — ' . $mailto : '' ?></p>

  <h2>Données collectées et finalités</h2>
  <ul>
    <li><strong>Formulaire de contact et de devis</strong> : nom, e-mail, téléphone et ville du chantier (facultatifs), type de travaux et description du projet. Finalité : répondre à votre demande et établir un devis. Base légale : mesures précontractuelles prises à votre demande et votre consentement.</li>
    <li><strong>Showroom</strong> : les teintes que vous choisissez ne sont pas enregistrées ; elles ne sont transmises que si vous les joignez vous-même à votre demande de devis.</li>
    <li><strong>Carte</strong> : la carte d’accès est fournie par Google Maps (Google Ireland Limited). Elle ne se charge que si vous cliquez pour l’afficher ; Google peut alors déposer ses propres cookies. Consultez <a href="https://policies.google.com/privacy" rel="noopener" target="_blank">policies.google.com/privacy</a>.</li>
    <li><strong>Protection contre le spam</strong> : une empreinte chiffrée et irréversible de votre adresse IP (jamais l’adresse elle-même) sert à limiter le nombre d’envois. Base légale : intérêt légitime (sécurité du site).</li>
  </ul>

  <h2>Durée de conservation</h2>
  <p>Vos demandes sont conservées le temps de les traiter, puis au maximum 3 ans après le dernier échange. Vous pouvez demander leur suppression à tout moment.</p>

  <h2>Destinataires</h2>
  <p>Vos données sont réservées à <?= e(legal('company')) ?>. Elles sont hébergées en France par OVH SAS, notre sous-traitant technique. Nous ne vendons ni ne louons vos données.</p>

  <h2>Cookies et traceurs</h2>
  <p>Ce site n’utilise aucun cookie publicitaire ni outil de mesure d’audience. Seul l’affichage volontaire de la carte Google Maps entraîne le dépôt de cookies par Google.</p>

  <h2>Vos droits</h2>
  <p>Vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité de vos données. Pour les exercer, <?= $mailto !== '' ? 'écrivez-nous à ' . $mailto : 'contactez-nous via la <a href="' . e(url('contact')) . '">page Contact</a>' ?> : nous répondons dans un délai d’un mois. Vous pouvez aussi introduire une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).</p>

  <h2>Sécurité</h2>
  <p>Le site est servi en HTTPS, l’administration est protégée par mot de passe et les formulaires sont protégés contre les abus.</p>
</section>
