<?php
$err = null;
$key = (string)config('install_key', '');
$keyDefined = $key !== '' && $key !== '__INSTALL_KEY__';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $tk = 'setup:' . client_ip();
    if (($w = throttle_wait($tk)) > 0) {
        $err = 'Trop d’essais. ' . wait_message($w);
    } elseif (!$keyDefined) {
        $err = 'La clé d’installation n’est pas définie dans app/config.php.';
    } else {
        $code  = (string)($_POST['install_key'] ?? '');
        $email = trim((string)($_POST['email'] ?? ''));
        $pw    = (string)($_POST['password'] ?? '');
        $pw2   = (string)($_POST['password2'] ?? '');
        if (!hash_equals($key, $code)) {
            throttle_fail($tk);
            usleep(600000);
            $err = 'Clé d’installation incorrecte.';
            if (($w = throttle_wait($tk)) > 0) $err .= ' Trop d’essais. ' . wait_message($w);
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err = 'Adresse e-mail invalide.';
        } elseif ($pw !== $pw2) {
            $err = 'Les deux mots de passe sont différents.';
        } elseif (($p = password_problem($pw, $email)) !== null) {
            $err = $p;
        } else {
            try {
                db()->prepare('INSERT INTO admin (id, email, password_hash, created_at) VALUES (1, ?, ?, ?)')->execute([$email, hash_pw($pw), now()]);
                throttle_ok($tk);
                login_session(admin_row());
                redirect('/admin/');
            } catch (PDOException $e) {
                $err = 'L’administration est déjà configurée.';
            }
        }
    }
}
admin_render('setup', ['err' => $err, 'keyDefined' => $keyDefined, 'email' => (string)($_POST['email'] ?? '')], 'Première configuration');
