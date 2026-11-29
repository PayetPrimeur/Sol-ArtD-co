<?php
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$valid = false;
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $st = db()->prepare('SELECT id FROM password_resets WHERE token_hash = ? AND used = 0 AND expires_at > ?');
    $st->execute([hash('sha256', $token), date('Y-m-d H:i:s')]);
    $valid = $st->fetch() !== false;
}
$err = null;

if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a  = admin_row();
    $pw = (string)($_POST['password'] ?? '');
    if ($pw !== (string)($_POST['password2'] ?? '')) {
        $err = 'Les deux mots de passe sont différents.';
    } elseif (($p = password_problem($pw, (string)$a['email'])) !== null) {
        $err = $p;
    } else {
        $pdo = db();
        $pdo->prepare('UPDATE admin SET password_hash = ?, session_gen = session_gen + 1 WHERE id = 1')->execute([hash_pw($pw)]);
        $pdo->exec('UPDATE password_resets SET used = 1 WHERE used = 0');
        throttle_ok('login:' . client_ip());
        logout();
        flash('Mot de passe modifié. Vous pouvez vous connecter.');
        redirect('/admin/');
    }
}
admin_render('reset', ['valid' => $valid, 'token' => $token, 'err' => $err], 'Nouveau mot de passe');
