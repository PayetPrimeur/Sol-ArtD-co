<h1>Tableau de bord</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<div class="cards">
  <a class="card" href="/admin/messages.php?status=new"><b><?= (int)$counts['messages'] ?></b><span>Nouvelles demandes de devis et messages</span><span class="soon">Voir →</span></a>
  <a class="card" href="/admin/contenu.php?a-valider"><b><?= (int)$counts['pending'] ?></b><span>Contenus à valider avant publication</span><span class="soon">Vérifier →</span></a>
</div>
<div class="cards">
  <a class="card" href="/admin/contenu.php?s=home"><span>Textes des pages</span><span class="soon">Modifier →</span></a>
  <a class="card" href="/admin/photos.php"><span>Photos du site</span><span class="soon">Gérer →</span></a>
  <a class="card" href="/admin/securite.php"><span>Mot de passe et e-mail</span><span class="soon">Gérer →</span></a>
</div>
