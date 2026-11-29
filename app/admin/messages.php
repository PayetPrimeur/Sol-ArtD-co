<?php
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $do = (string)($_POST['do'] ?? '');
    if ($do === 'done' || $do === 'new') {
        $pdo->prepare('UPDATE contacts SET status = ? WHERE id = ?')->execute([$do, $id]);
    } elseif ($do === 'delete') {
        $pdo->prepare('DELETE FROM contacts WHERE id = ?')->execute([$id]);
        flash('Message supprimé.');
    }
    redirect('/admin/messages.php' . (($_POST['f'] ?? '') === 'new' ? '?status=new' : ''));
}

$only = ($_GET['status'] ?? '') === 'new';
$rows = $pdo->query('SELECT * FROM contacts' . ($only ? " WHERE status = 'new'" : '') . ' ORDER BY created_at DESC, id DESC LIMIT 300')->fetchAll();
$topics = contact_topics();
admin_render('messages', ['rows' => $rows, 'only' => $only, 'topics' => $topics, 'flash' => flash_pull()], 'Messages');
