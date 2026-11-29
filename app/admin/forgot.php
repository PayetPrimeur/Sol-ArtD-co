<?php
if (is_logged_in()) redirect('/admin/securite.php');
$sent = false;
$err = null;
$devLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($w = throttle_gap('forgot:' . client_ip(), 120)) > 0) {
        $err = 'Une demande vient d’être faite. ' . wait_message($w);
    } else {
        $sent = true;
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $a = admin_row();
        $recent = $a ? (int)db()->query("SELECT COUNT(*) FROM password_resets WHERE expires_at > '" . date('Y-m-d H:i:s', time() - 86400 + 1800) . "'")->fetchColumn() : 0;
        if ($a && hash_equals(mb_strtolower((string)$a['email']), $email) && $recent < 5 && throttle_gap('mail:reset', 120) === 0) {
            $token = bin2hex(random_bytes(32));
            db()->prepare('INSERT INTO password_resets (token_hash, expires_at, used) VALUES (?, ?, 0)')
                ->execute([hash('sha256', $token), date('Y-m-d H:i:s', time() + 1800)]);
            $base = site_url();
            if ($base === '') {
                error_log('site_url non défini dans app/config.php : e-mail de réinitialisation non envoyé');
            } else {
                $link = $base . '/admin/reinit.php?token=' . $token;
                send_mail((string)$a['email'], 'Réinitialisation du mot de passe',
                    "Bonjour,\n\nUne demande de réinitialisation du mot de passe de l'administration a été faite.\n"
                    . "Ce lien est valable 30 minutes et ne peut servir qu'une fois :\n\n$link\n\n"
                    . "Si vous n'êtes pas à l'origine de cette demande, ignorez ce message : votre mot de passe reste inchangé.\n");
                if (config('env') === 'dev') $devLink = $link;
            }
        }
    }
}
admin_render('forgot', ['sent' => $sent, 'err' => $err, 'devLink' => $devLink], 'Mot de passe oublié');
