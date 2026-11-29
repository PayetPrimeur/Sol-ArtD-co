<?php
declare(strict_types=1);

function contact_topics(): array
{
    $t = ['' => 'Demande de devis ou question générale'];
    foreach (services() as $k => $s) $t[$k] = $s['name'];
    $t['autre'] = 'Autre projet';
    return $t;
}

function contact_blank(): array
{
    return ['name' => '', 'email' => '', 'phone' => '', 'city' => '', 'topic' => '', 'message' => '', 'consent' => ''];
}

/** Pré-remplissage depuis un lien (?sujet=moquette&config=…), par exemple depuis le showroom. */
function contact_prefill(): array
{
    $f = contact_blank();
    $topic = (string)($_GET['sujet'] ?? '');
    if (array_key_exists($topic, contact_topics())) $f['topic'] = $topic;
    $cfg = trim(preg_replace('/[\x00-\x1f<>]/u', ' ', (string)($_GET['config'] ?? '')) ?? '');
    if ($cfg !== '' && mb_strlen($cfg) <= 300) {
        $f['message'] = "Bonjour,\n\nJe souhaite un devis pour une moquette de pierre avec cette composition :\n" . $cfg
                      . "\n\nType de surface (allée, terrasse, escalier…) :\nSurface approximative (m²) :\n";
    }
    return $f;
}

function contact_handle(): array
{
    $form = form_post(contact_blank());
    if (form_is_bot()) return ['ok' => true, 'errors' => [], 'form' => contact_blank()];
    if (($e = form_timing_error()) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    if (!array_key_exists($form['topic'], contact_topics())) $form['topic'] = '';

    $errors = form_identity_errors($form);
    if (mb_strlen($form['city']) > 120 || preg_match('/[\x00-\x1f]/', $form['city'])) $errors['city'] = 'Indiquez une ville valide (120 caractères maximum).';
    if (mb_strlen($form['message']) < 10) $errors['message'] = 'Décrivez votre projet (10 caractères minimum).';
    elseif (mb_strlen($form['message']) > 3000) $errors['message'] = 'Message trop long (3 000 caractères maximum).';
    if ($errors) return ['ok' => false, 'errors' => $errors, 'form' => $form];

    if (($e = form_rate_error('contacts', 5, 100)) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    $pdo = db();
    $pdo->prepare('INSERT INTO contacts (name, email, phone, topic, message, status, email_sent, created_at, ip_hash, city) VALUES (?,?,?,?,?,?,0,?,?,?)')
        ->execute([$form['name'], $form['email'], $form['phone'], $form['topic'], $form['message'], 'new', now(), form_ip_hash(), $form['city']]);
    $id = (int)$pdo->lastInsertId();

    $label = contact_topics()[$form['topic']];
    $base = rtrim((string)config('site_url', ''), '/');
    $body = "Nouvelle demande depuis le site (n° $id)\n\nSujet : $label\n"
          . "Nom : {$form['name']}\nE-mail : {$form['email']}\nTéléphone : " . ($form['phone'] !== '' ? $form['phone'] : 'non précisé') . "\n"
          . "Ville du chantier : " . ($form['city'] !== '' ? $form['city'] : 'non précisée') . "\n\n"
          . "Message :\n{$form['message']}\n\n"
          . "Vous pouvez répondre directement à cet e-mail : la réponse ira à l'expéditeur.\n"
          . ($base !== '' ? "Voir dans l'administration : $base/admin/messages.php\n" : '');
    $to = (string)config('contact_to', config('contact_email', site('email')));
    $sent = $to !== '' && send_mail($to, 'Demande du site : ' . $label . ' — ' . $form['name'], $body, $form['email']);
    if ($sent) $pdo->prepare('UPDATE contacts SET email_sent = 1 WHERE id = ?')->execute([$id]);
    else error_log("Demande $id enregistrée mais e-mail non envoyé (vérifiez « mail » et « contact_email » dans app/config.php)");
    return ['ok' => true, 'errors' => [], 'form' => contact_blank()];
}
