<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$key = (string)config('install_key', '');
if ($key === '' || $key === '__INSTALL_KEY__' || !hash_equals($key, (string)($_GET['key'] ?? ''))) {
    http_response_code(404);
    exit('404');
}

$rows = [];
$add = function (string $label, bool $ok, string $detail = '', bool $warn = false) use (&$rows): void {
    $rows[] = [$label, $ok, $detail, $warn];
};

$add('Version de PHP (8.1 minimum)', version_compare(PHP_VERSION, '8.1.0', '>='), PHP_VERSION);
$driver = (string)config('db.driver');
foreach (['pdo', 'pdo_' . $driver, 'mbstring', 'gd', 'fileinfo', 'openssl', 'json'] as $ext) {
    $add('Extension PHP « ' . $ext . ' »', extension_loaded($ext));
}
if (extension_loaded('gd')) {
    $g = gd_info();
    $add('GD : JPEG et PNG', !empty($g['JPEG Support']) && !empty($g['PNG Support']));
    $add('GD : WebP', !empty($g['WebP Support']), '', true);
}
$add('Taille d\'envoi PHP', true, 'upload_max_filesize ' . ini_get('upload_max_filesize') . ' · post_max_size ' . ini_get('post_max_size') . ' (idéal : 8M / 40M ou plus ; sinon ajoutez les photos une ou deux à la fois)');
$add('E-mails', true, 'mode « ' . config('mail.driver', 'log') . ' »' . (config('mail.driver', 'log') === 'log' ? ' : rien n\'est envoyé, les messages sont écrits dans storage/logs/mail.log' : ''), config('mail.driver', 'log') === 'log');
if (isset($_GET['testmail'])) {
    $ok = send_mail((string)config('contact_to', config('contact_email', '')), 'Test d\'envoi — ' . site('name'), "Si vous lisez ce message, l'envoi d'e-mails fonctionne.\n", null);
    $add('Envoi d\'un e-mail de test à ' . (string)config('contact_to', config('contact_email', '')), $ok, $ok ? 'accepté par le serveur (vérifiez la boîte de réception et les indésirables)' : 'ÉCHEC : voir storage/logs/php.log');
}
$add('Mode', true, (string)config('env') . ($driver ? ' · base ' . $driver : ''), config('env') === 'dev' && $driver === 'mysql');

try {
    $pdo = db();
    $add('Connexion à la base de données', true);
    $n = (int)$pdo->query('SELECT COUNT(*) FROM migrations')->fetchColumn();
    $add('Tables créées (migrations)', $n >= 1, $n . ' appliquée(s)');
} catch (Throwable $e) {
    $add('Connexion à la base de données', false, 'Échec : vérifiez la section « db » de app/config.php');
    error_log((string)$e);
}

@mkdir(STORAGE_DIR . '/sessions', 0700, true);
foreach (['storage' => STORAGE_DIR, 'storage/logs' => STORAGE_DIR . '/logs', 'storage/sessions' => STORAGE_DIR . '/sessions', 'www/uploads' => WWW_DIR . '/uploads'] as $name => $dir) {
    $add('Dossier « ' . $name . ' » accessible en écriture', is_dir($dir) && is_writable($dir));
}
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$add('Connexion sécurisée (HTTPS)', $https, $https ? '' : 'Activez le SSL et la redirection HTTPS dans l\'espace client', config('env') === 'dev');
$add('Adresse IP détectée', true, client_ip() . ' — en ligne, ce doit être VOTRE adresse, pas celle du serveur (sinon activez « trust_proxy »)');
$su = (string)config('site_url', '');
$add('Adresse du site (site_url) définie', $su !== '' && !str_contains($su, 'localhost'), $su, config('env') === 'dev');
$add('Algorithme de mot de passe', true, defined('PASSWORD_ARGON2ID') ? 'Argon2id' : 'bcrypt (Argon2id indisponible ici)');
$add('Clé d\'installation définie', true);
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Diagnostic</title>
<style>body{font:16px/1.5 system-ui,sans-serif;max-width:720px;margin:32px auto;padding:0 16px}li{margin:6px 0;list-style:none}.ok{color:#17803d}.ko{color:#b3261e}.wa{color:#9a6700}small{color:#555}</style></head><body>
<h1>Diagnostic du site</h1><ul>
<?php foreach ($rows as [$label, $ok, $detail, $warn]): ?>
<li class="<?= $ok ? 'ok' : ($warn ? 'wa' : 'ko') ?>"><?= $ok ? '✓' : ($warn ? '!' : '✗') ?> <?= e($label) ?><?= $detail !== '' ? ' <small>— ' . e($detail) . '</small>' : '' ?></li>
<?php endforeach ?>
</ul>
<p><small>Aucun mot de passe ni information secrète n'est affiché sur cette page.</small></p>
</body></html>
