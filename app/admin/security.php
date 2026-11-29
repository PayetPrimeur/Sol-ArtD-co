<?php
require_admin();
$errors = ['password' => null, 'email' => null];
$a = admin_row();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form = (string)($_POST['form'] ?? '');
    $form = in_array($form, ['password', 'email'], true) ? $form : 'password';
    $tk = 'sec:' . client_ip();
    if (($w = throttle_wait($tk)) > 0) {
        $errors[$form] = 'Trop d’essais. ' . wait_message($w);
    } elseif (!password_verify((string)($_POST['current'] ?? ''), $a['password_hash'])) {
        throttle_fail($tk);
        usleep(600000);
        $errors[$form] = 'Mot de passe actuel incorrect.';
    } else {
        throttle_ok($tk);
        if ($form === 'password') {
            $new = (string)($_POST['password'] ?? '');
            if ($new !== (string)($_POST['password2'] ?? '')) {
                $errors['password'] = 'Les deux nouveaux mots de passe sont différents.';
            } elseif (($p = password_problem($new, (string)$a['email'])) !== null) {
                $errors['password'] = $p;
            } else {
                $pdo = db();
                $pdo->prepare('UPDATE admin SET password_hash = ?, session_gen = session_gen + 1 WHERE id = 1')->execute([hash_pw($new)]);
                $pdo->exec('UPDATE password_resets SET used = 1 WHERE used = 0');
                $_SESSION['gen'] = (int)admin_row()['session_gen'];
                session_regenerate_id(true);
                flash('Mot de passe modifié. Les autres sessions ont été déconnectées.');
                redirect('/admin/securite.php');
            }
        } else {
            $mail = trim((string)($_POST['email'] ?? ''));
            if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Adresse e-mail invalide.';
            } else {
                db()->prepare('UPDATE admin SET email = ? WHERE id = 1')->execute([$mail]);
                flash('Adresse e-mail modifiée.');
                redirect('/admin/securite.php');
            }
        }
    }
}
admin_render('security', ['errors' => $errors, 'email' => (string)admin_row()['email'], 'flash' => flash_pull()], 'Sécurité');
