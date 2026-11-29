<div class="adm-split">
<nav class="adm-side" aria-label="Rubriques">
  <a class="side-pend<?= $pendingView ? ' on' : '' ?>" href="/admin/contenu.php?a-valider">À valider (<?= content_pending_count() ?>)</a>
  <?php $group = null; foreach ($sections as $sk => $sec): if ($sec['group'] !== $group): $group = $sec['group']; ?><p><?= e($group) ?></p><?php endif ?>
  <a href="/admin/contenu.php?s=<?= e(rawurlencode($sk)) ?>"<?= !$pendingView && $sk === $key ? ' class="on"' : '' ?>><?= e($sec['label']) ?></a>
  <?php endforeach ?>
</nav>
<div class="adm-main">
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<?php if ($pendingView): ?>
  <h1>Contenus à valider</h1>
  <p class="hint">Ces contenus s’affichent sur la version de test (soulignés en pointillés rouges) mais <strong>restent masqués sur le site en production</strong> tant qu’ils n’ont pas été confirmés. Pour les publier, ouvrez la rubrique, vérifiez ou corrigez le texte, puis cochez « Contenu vérifié ».</p>
  <?php if (!$pending): ?><p class="notice">Tout est validé.</p><?php endif ?>
  <table class="tbl">
    <thead><tr><th>Rubrique</th><th>Champ</th><th>À vérifier</th></tr></thead>
    <tbody>
    <?php foreach ($pending as [$sk, $sl, $fl, $why]): ?>
      <tr><td><a class="lnk" href="/admin/contenu.php?s=<?= e(rawurlencode($sk)) ?>"><?= e($sl) ?></a></td><td><?= e($fl) ?></td><td><?= e($why) ?></td></tr>
    <?php endforeach ?>
    </tbody>
  </table>
<?php else: $sec = $sections[$key]; ?>
  <div class="bar"><h1><?= e($sec['label']) ?></h1><a class="btn btn-line" href="<?= e(content_section_url($key)) ?>" target="_blank" rel="noopener">Voir la page</a></div>
  <p class="hint">Mise en forme : <code>**mots en gras**</code> et <code>*mots en italique*</code>. Une ligne vide sépare deux paragraphes. Laissez un champ vide pour ne rien afficher.</p>
  <form method="post" class="cform">
    <?= csrf_field() ?>
    <?php foreach ($sec['fields'] as $slot => $d): $id = str_replace('.', '_', $slot); $r = $rows[$slot] ?? null;
      $fr = $r !== null ? (string)$r['fr'] : (string)$d['fr']; $en = $r !== null ? (string)$r['en'] : (string)$d['en'];
      $edited = $r !== null; $check = $d['check'] ?? null; $ok = $r !== null && (int)$r['validated'] === 1; ?>
    <fieldset class="cfield<?= $check && !$ok ? ' is-check' : '' ?>" id="f-<?= e($id) ?>">
      <legend><?= e($d['label']) ?><?php if ($edited): ?> <span class="rtag">Modifié</span><?php endif ?></legend>
      <?php if ($check): ?><p class="checknote<?= $ok ? ' done' : '' ?>"><?= $ok ? 'Vérifié' : 'À vérifier' ?> : <?= e($check) ?></p><?php endif ?>
      <?php if ($d['type'] === 'bool'): ?>
        <label class="inline"><input type="checkbox" name="fr[<?= e($id) ?>]" value="1"<?= $fr === '1' ? ' checked' : '' ?>> Oui</label>
      <?php else: $multi = $d['type'] !== 'line'; $rowsN = $d['type'] === 'line' ? 1 : min(14, max(3, (int)ceil(mb_strlen($fr) / 90) + substr_count($fr, "\n") + 1)); ?>
        <div class="langs<?= ($d['lang'] ?? 'both') === 'both' && english_enabled() ? ' two' : '' ?>">
          <label><span>Français</span>
            <?php if ($multi): ?><textarea name="fr[<?= e($id) ?>]" rows="<?= $rowsN ?>" maxlength="<?= (int)$d['max'] ?>"><?= e($fr) ?></textarea>
            <?php else: ?><input type="text" name="fr[<?= e($id) ?>]" maxlength="<?= (int)$d['max'] ?>" value="<?= e($fr) ?>"><?php endif ?>
          </label>
          <?php if (($d['lang'] ?? 'both') === 'both' && english_enabled()): ?>
          <label><span>English</span>
            <?php if ($multi): ?><textarea name="en[<?= e($id) ?>]" rows="<?= $rowsN ?>" maxlength="<?= (int)$d['max'] ?>"><?= e($en) ?></textarea>
            <?php else: ?><input type="text" name="en[<?= e($id) ?>]" maxlength="<?= (int)$d['max'] ?>" value="<?= e($en) ?>"><?php endif ?>
          </label>
          <?php endif ?>
        </div>
        <p class="hint small"><?= (int)$d['max'] ?> caractères maximum.</p>
      <?php endif ?>
      <div class="cfoot">
        <?php if ($check): ?><label class="inline"><input type="checkbox" name="ok[<?= e($id) ?>]" value="1"<?= $ok ? ' checked' : '' ?>> Contenu vérifié, publiable</label><?php endif ?>
        <?php if ($edited): ?><label class="inline muted"><input type="checkbox" name="reset[<?= e($id) ?>]" value="1"> Rétablir le texte d’origine</label><?php endif ?>
      </div>
      <?php if (isset($errors[$slot])): ?><p class="err" role="alert"><?= e($errors[$slot]) ?></p><?php endif ?>
    </fieldset>
    <?php endforeach ?>
    <div class="savebar"><button class="btn btn-save" type="submit">Enregistrer</button></div>
  </form>
<?php endif ?>
</div>
</div>
