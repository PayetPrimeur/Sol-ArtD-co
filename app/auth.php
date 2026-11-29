<?php
declare(strict_types=1);

const SESSION_IDLE = 7200;
const SESSION_MAX  = 28800;

function https_on(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (config('trust_proxy', false) && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function client_ip(): string
{
    if (config('trust_proxy', false) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = array_map('trim', explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']));
        $ip = end($parts);
        if ($ip !== false && filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
    }
    return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function admin_headers(): void
{
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header('X-Frame-Options: DENY');
}

function session_start_secure(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $dir = STORAGE_DIR . '/sessions';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    if (is_dir($dir) && is_writable($dir)) session_save_path($dir);
    session_name('solartdeco_admin');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/',
        'secure'   => https_on() || config('env') === 'production',
        'httponly' => true, 'samesite' => 'Strict',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string)SESSION_MAX);
    session_start();
}

function purge_sessions(): void
{
    foreach (glob(STORAGE_DIR . '/sessions/sess_*') ?: [] as $f) {
        if (is_file($f) && filemtime($f) < time() - SESSION_MAX) @unlink($f);
    }
}

function admin_row(): ?array
{
    $r = db()->query('SELECT * FROM admin WHERE id = 1')->fetch();
    return $r ?: null;
}

function login_session(array $admin): void
{
    session_start_secure();
    session_regenerate_id(true);
    $_SESSION = ['auth_at' => time(), 'last' => time(), 'gen' => (int)$admin['session_gen'], 'csrf' => bin2hex(random_bytes(32))];
    purge_sessions();
}

function logout(): void
{
    session_start_secure();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Strict']);
    session_destroy();
}

function is_logged_in(): bool
{
    static $cache = null;
    if ($cache !== null) return $cache;
    session_start_secure();
    if (empty($_SESSION['auth_at'])) return $cache = false;
    $a = admin_row();
    $now = time();
    if (!$a
        || $now - (int)($_SESSION['last'] ?? 0) > SESSION_IDLE
        || $now - (int)$_SESSION['auth_at'] > SESSION_MAX
        || (int)($_SESSION['gen'] ?? 0) !== (int)$a['session_gen']) {
        logout();
        return $cache = false;
    }
    $_SESSION['last'] = $now;
    return $cache = true;
}

function require_admin(): void
{
    if (!is_logged_in()) redirect('/admin/');
}

function csrf_token(): string
{
    session_start_secure();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    session_start_secure();
    $t = (string)($_POST['_csrf'] ?? '');
    if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], $t)) {
        http_response_code(403);
        exit('Formulaire expiré ou invalide. Revenez en arrière, rechargez la page et réessayez.');
    }
}

function flash(string $msg): void
{
    session_start_secure();
    $_SESSION['flash'] = $msg;
}

function flash_pull(): ?string
{
    session_start_secure();
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function throttle_wait(string $key): int
{
    $st = db()->prepare('SELECT locked_until FROM throttle WHERE k = ?');
    $st->execute([$key]);
    return max(0, (int)$st->fetchColumn() - time());
}

function throttle_fail(string $key, int $max = 3): void
{
    $pdo = db();
    $now = time();
    $pdo->prepare('DELETE FROM throttle WHERE locked_until < ? AND updated_at < ?')->execute([$now - 86400, $now - 86400]);
    try {
        $pdo->prepare('INSERT INTO throttle (k, attempts, level, locked_until, updated_at) VALUES (?, 0, 0, 0, ?)')->execute([$key, $now]);
    } catch (PDOException $e) {  }
    $pdo->prepare('UPDATE throttle SET attempts = attempts + 1, updated_at = ? WHERE k = ?')->execute([$now, $key]);
    $st = $pdo->prepare('SELECT attempts, level FROM throttle WHERE k = ?');
    $st->execute([$key]);
    $r = $st->fetch();
    if ($r && (int)$r['attempts'] >= $max) {
        $level = min((int)$r['level'] + 1, 10);
        $pdo->prepare('UPDATE throttle SET attempts = 0, level = ?, locked_until = ? WHERE k = ?')
            ->execute([$level, $now + min(120 * 2 ** ($level - 1), 3600), $key]);
    }
}

function throttle_ok(string $key): void
{
    db()->prepare('DELETE FROM throttle WHERE k = ?')->execute([$key]);
}

function throttle_gap(string $key, int $seconds): int
{
    $w = throttle_wait($key);
    if ($w > 0) return $w;
    $now = time();
    $pdo = db();
    $pdo->prepare('DELETE FROM throttle WHERE k = ?')->execute([$key]);
    $pdo->prepare('INSERT INTO throttle (k, attempts, level, locked_until, updated_at) VALUES (?, 0, 0, ?, ?)')->execute([$key, $now + $seconds, $now]);
    return 0;
}

function wait_message(int $s): string
{
    return 'Réessayez dans ' . ($s < 60 ? $s . ' secondes' : (int)ceil($s / 60) . ' minutes') . '.';
}

function hash_pw(string $pw): string
{
    return password_hash($pw, defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT);
}

function password_problem(string $pw, string $email = ''): ?string
{
    if (mb_strlen($pw) < 12) return 'Le mot de passe doit contenir au moins 12 caractères. Une phrase de 4 mots ou plus convient très bien.';
    if (strlen($pw) > 200) return 'Le mot de passe est trop long (200 caractères maximum).';
    if (!defined('PASSWORD_ARGON2ID') && strlen($pw) > 72) return 'Le mot de passe est trop long (72 caractères maximum sur cet hébergement).';
    if (preg_match('/^(.)\1+$/u', $pw)) return 'Ce mot de passe est trop prévisible.';
    $low = mb_strtolower($pw);
    foreach (['azertyuiop', 'qwertyuiop', '123456789', 'motdepasse', 'password', 'solartdeco', 'artdeco'] as $weak) {
        if (str_contains($low, $weak) && mb_strlen($pw) < 20) return 'Ce mot de passe est trop courant ou trop prévisible.';
    }
    $local = mb_strtolower(explode('@', $email)[0] ?? '');
    if (mb_strlen($local) >= 4 && str_contains($low, $local)) return 'Le mot de passe ne doit pas contenir votre adresse e-mail.';
    return null;
}

function site_url(): string
{
    $u = rtrim((string)config('site_url', ''), '/');
    if ($u !== '') return $u;
    if (config('env') === 'dev') return (https_on() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return '';
}

function admin_render(string $view, array $vars = [], string $title = 'Administration'): void
{
    $logged = is_logged_in();
    $newMsg = $logged ? (int)db()->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn() : 0;
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP_DIR . '/views/admin/' . $view . '.php';
    $content = ob_get_clean();
    require APP_DIR . '/views/admin/layout.php';
}
