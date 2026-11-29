<?php
declare(strict_types=1);

const FORM_MIN_SECONDS = 4;

function form_token(): string
{
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t, (string)config('install_key', ''));
}

function form_token_age(string $tok): ?int
{
    if (!preg_match('/^(\d{9,12})\.([a-f0-9]{64})$/', $tok, $m)) return null;
    if (!hash_equals(hash_hmac('sha256', $m[1], (string)config('install_key', '')), $m[2])) return null;
    return time() - (int)$m[1];
}

function form_ip_hash(): string
{
    return hash_hmac('sha256', client_ip(), (string)config('install_key', ''));
}

function form_is_bot(): bool
{
    return trim((string)($_POST['website'] ?? '')) !== '';
}

function form_timing_error(): ?string
{
    $age = form_token_age((string)($_POST['t'] ?? ''));
    if ($age === null || $age > 7200) return t('Le formulaire a expiré, veuillez l’envoyer de nouveau.', 'The form has expired, please send it again.');
    if ($age < FORM_MIN_SECONDS) return t('Envoi trop rapide, réessayez dans un instant.', 'Sent too quickly, please try again in a moment.');
    return null;
}

function form_identity_errors(array $form): array
{
    $errors = [];
    if (preg_match('/[\x00-\x1f]/', $form['name']) || mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120) $errors['name'] = t('Indiquez votre nom (2 à 120 caractères).', 'Please enter your name (2 to 120 characters).');
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) $errors['email'] = t('Adresse e-mail invalide.', 'Invalid email address.');
    if ($form['phone'] !== '' && !preg_match('/^[0-9 +().-]{6,40}$/', $form['phone'])) $errors['phone'] = t('Numéro de téléphone invalide.', 'Invalid phone number.');
    if (!captcha_check()) $errors['captcha'] = t('Mauvaise réponse à la question anti-spam, réessayez.', 'Wrong answer to the anti-spam question, please try again.');
    if ($form['consent'] !== '1') $errors['consent'] = t('Merci de cocher la case pour accepter la politique de confidentialité.', 'Please tick the box to accept the privacy policy.');
    return $errors;
}

function form_rate_error(string $table, int $perIpHour, int $perDay): ?string
{
    $pdo = db();
    $st = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE ip_hash = ? AND created_at > ?");
    $st->execute([form_ip_hash(), date('Y-m-d H:i:s', time() - 3600)]);
    if ((int)$st->fetchColumn() >= $perIpHour) return t('Trop d’envois depuis votre connexion. Réessayez plus tard ou appelez-nous.', 'Too many submissions from your connection. Please try later or call us.');
    $st = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE created_at > ?");
    $st->execute([date('Y-m-d H:i:s', time() - 86400)]);
    if ((int)$st->fetchColumn() >= $perDay) return t('Le formulaire est momentanément indisponible. Écrivez-nous directement par e-mail.', 'The form is temporarily unavailable. Please email us directly.');
    return null;
}

function form_post(array $blank): array
{
    foreach ($blank as $k => $_) {
        if (!is_array($blank[$k])) $blank[$k] = trim((string)($_POST[$k] ?? ''));
    }
    return $blank;
}
