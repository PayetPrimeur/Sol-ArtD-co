<?php
declare(strict_types=1);

function captcha_sign(int $a, int $b, int $ts): string
{
    return hash_hmac('sha256', "cap|$a|$b|$ts", (string)config('install_key', ''));
}

function captcha_new(): array
{
    $a = random_int(0, 9);
    $b = random_int(0, 9);
    $ts = time();
    $good = $a + $b;
    $opts = [$good];
    while (count($opts) < 4) {
        $v = random_int(0, 18);
        if (!in_array($v, $opts, true)) $opts[] = $v;
    }
    shuffle($opts);
    return ['a' => $a, 'b' => $b, 'options' => $opts, 'token' => "$a.$b.$ts." . captcha_sign($a, $b, $ts)];
}

function captcha_check(): bool
{
    $tok = (string)($_POST['cq'] ?? '');
    $ans = (string)($_POST['cans'] ?? '');
    if (!preg_match('/^([0-9])\.([0-9])\.(\d{9,12})\.([a-f0-9]{64})$/', $tok, $m) || !preg_match('/^\d{1,2}$/', $ans)) return false;
    [$a, $b, $ts] = [(int)$m[1], (int)$m[2], (int)$m[3]];
    if (!hash_equals(captcha_sign($a, $b, $ts), $m[4])) return false;
    if (time() - $ts > 7200) return false;
    return (int)$ans === $a + $b;
}
