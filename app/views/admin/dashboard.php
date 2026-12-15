<h1>Tableau de bord</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<a class="card card-hero" href="/?edit=1">
  <span class="ch-ico" aria-hidden="true">✎</span>
  <span class="ch-txt"><b>Modifier mon site</b><span>Votre site s’affiche tel que vos visiteurs le voient : cliquez sur un texte pour l’écrire, sur une photo pour la changer, puis publiez.</span></span>
  <?php if ($counts['drafts'] > 0): ?><span class="ch-tag"><?= (int)$counts['drafts'] ?> modification<?= $counts['drafts'] > 1 ? 's' : '' ?> en attente de publication</span><?php endif ?>
</a>
<div class="cards">
  <a class="card" href="/admin/messages.php?status=new"><b><?= (int)$counts['messages'] ?></b><span>Nouvelles demandes de devis et messages</span><span class="soon">Voir →</span></a>
  <?php if ($counts['pending'] > 0): ?><a class="card" href="/?edit=1"><b><?= (int)$counts['pending'] ?></b><span>Textes proposés à vérifier (encadrés en rouge sur le site)</span><span class="soon">Vérifier →</span></a><?php endif ?>
</div>
<div class="cards">
  <a class="card" href="/admin/coordonnees.php"><span>Téléphone, adresse, horaires</span><span class="soon">Modifier →</span></a>
  <a class="card" href="/admin/photos.php"><span>Toutes les photos (liste)</span><span class="soon">Gérer →</span></a>
  <a class="card" href="/admin/reseaux.php"><span>Réseaux sociaux</span><span class="soon">Gérer →</span></a>
  <a class="card" href="/admin/securite.php"><span>Mot de passe et e-mail</span><span class="soon">Gérer →</span></a>
</div>
