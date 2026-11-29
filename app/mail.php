<?php
declare(strict_types=1);

function send_mail(string $to, string $subject, string $body, ?string $replyTo = null): bool
{
    $driver = (string)config('mail.driver', 'log');
    $to = mail_clean($to);
    $replyTo = $replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL) ? mail_clean($replyTo) : null;
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;

    if ($driver === 'log') {
        @mkdir(STORAGE_DIR . '/logs', 0775, true);
        $entry = sprintf("[%s] À : %s%s\nObjet : %s\n%s\n----------\n", date('c'), $to, $replyTo ? " (répondre à : $replyTo)" : '', $subject, $body);
        return file_put_contents(STORAGE_DIR . '/logs/mail.log', $entry, FILE_APPEND | LOCK_EX) !== false;
    }

    $from = mail_clean((string)config('mail.from', config('contact_email', '')));
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) { error_log('mail.from invalide dans app/config.php'); return false; }
    $fromName = mail_clean((string)config('mail.from_name', config('site_name', '')));
    $host = parse_url((string)config('site_url', ''), PHP_URL_HOST) ?: 'localhost';

    $headers = [
        'Date: ' . date('r'),
        'From: ' . ($fromName !== '' ? mail_b64($fromName) . " <$from>" : $from),
        'To: ' . $to,
        'Subject: ' . mail_b64(mail_clean($subject)),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $host . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    if ($replyTo) $headers[] = 'Reply-To: ' . $replyTo;
    $encoded = chunk_split(base64_encode(str_replace(["\r\n", "\r"], "\n", $body)), 76, "\r\n");

    if ($driver === 'smtp') return smtp_send($from, $to, implode("\r\n", $headers) . "\r\n\r\n" . $encoded);
    if ($driver === 'mail') {
        $h = array_slice($headers, 1);
        $h = array_values(array_filter($h, fn($l) => !str_starts_with($l, 'To:') && !str_starts_with($l, 'Subject:')));
        return @mail($to, mail_b64(mail_clean($subject)), $encoded, implode("\r\n", $h), '-f' . $from);
    }
    return false;
}

function mail_clean(string $s): string
{
    return trim(preg_replace('/[\r\n\0]+/', ' ', $s) ?? '');
}

function mail_b64(string $s): string
{
    return preg_match('/^[\x20-\x7e]*$/', $s) ? $s : '=?UTF-8?B?' . base64_encode($s) . '?=';
}

function smtp_send(string $from, string $to, string $message): bool
{
    $host = (string)config('mail.host', '');
    $enc  = (string)config('mail.encryption', 'ssl');
    $port = (int)config('mail.port', $enc === 'ssl' ? 465 : ($enc === 'tls' ? 587 : 25));
    $user = (string)config('mail.user', '');
    $pass = (string)config('mail.pass', '');
    if ($host === '') { error_log('mail.host manquant dans app/config.php'); return false; }

    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host]]);
    $fp = @stream_socket_client(($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $en, $es, 12, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) { error_log("SMTP : connexion impossible à $host:$port ($es)"); return false; }
    stream_set_timeout($fp, 12);

    $read = function () use ($fp): array {
        $code = 0; $text = '';
        while (($l = fgets($fp, 1024)) !== false) {
            $text .= $l;
            $code = (int)substr($l, 0, 3);
            if (strlen($l) < 4 || $l[3] !== '-') break;
        }
        return [$code, $text];
    };
    $cmd = function (string $c, array $ok) use ($fp, $read): bool {
        fwrite($fp, $c . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $ok, true)) { error_log('SMTP : réponse inattendue (' . trim(substr($text, 0, 200)) . ')'); return false; }
        return true;
    };

    try {
        [$code] = $read();
        if ($code !== 220) { error_log("SMTP : accueil refusé ($code)"); return false; }
        $me = parse_url((string)config('site_url', ''), PHP_URL_HOST) ?: 'localhost';
        if (!$cmd("EHLO $me", [250])) return false;
        if ($enc === 'tls') {
            if (!$cmd('STARTTLS', [220])) return false;
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) { error_log('SMTP : échec du chiffrement TLS'); return false; }
            if (!$cmd("EHLO $me", [250])) return false;
        }
        if ($user !== '') {
            if (!$cmd('AUTH LOGIN', [334]) || !$cmd(base64_encode($user), [334]) || !$cmd(base64_encode($pass), [235])) return false;
        }
        if (!$cmd("MAIL FROM:<$from>", [250]) || !$cmd("RCPT TO:<$to>", [250, 251]) || !$cmd('DATA', [354])) return false;
        $data = preg_replace('/^\./m', '..', str_replace("\r\n", "\n", $message));
        $data = str_replace("\n", "\r\n", $data);
        if (!$cmd($data . "\r\n.", [250])) return false;
        @fwrite($fp, "QUIT\r\n");
        return true;
    } finally {
        @fclose($fp);
    }
}
