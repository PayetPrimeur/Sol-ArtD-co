<?php
$err = null;
$flash = flash_pull();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $tk = 'login:' . client_ip();
    if (($w = throttle_wait($tk)) > 0) {
        $err = 'Trop d’essais. ' . wait_message($w);
    } else {
        $pw = (string)($_POST['password'] ?? '');
        $a  = admin_row();
        if ($a && password_verify($pw, $a['password_hash'])) {
            throttle_ok($tk);
            if (password_needs_rehash($a['password_hash'], defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admin SET password_hash = ? WHERE id = 1')->execute([hash_pw($pw)]);
            }
            login_session($a);
            redirect('/admin/');
        }
        throttle_fail($tk);
        usleep(600000);
        $err = 'Mot de passe incorrect.';
        if (($w = throttle_wait($tk)) > 0) $err .= ' Trop d’essais. ' . wait_message($w);
    }
}
admin_render('login', ['err' => $err, 'flash' => $flash], 'Connexion');
