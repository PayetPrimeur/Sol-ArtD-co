<?php
$root   = dirname(__DIR__);
$target = $root . '/app/config.php';
if (is_file($target)) { fwrite(STDERR, "app/config.php existe déjà : rien n'a été modifié.\n"); exit(1); }
$key = bin2hex(random_bytes(16));
file_put_contents($target, str_replace('__INSTALL_KEY__', $key, (string)file_get_contents($root . '/app/config.sample.php')));
chmod($target, 0600);
echo "app/config.php créé.\nClé d'installation : $key\n";
echo "Lancez le site :  php -S localhost:8002 -t www dev-router.php\n";
echo "Diagnostic :      http://localhost:8002/check.php?key=$key\n";
