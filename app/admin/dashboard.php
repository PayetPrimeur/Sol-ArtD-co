<?php
$pdo = db();
$counts = [
    'messages' => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
    'pending'  => content_pending_count(),
    'drafts'   => drafts_count(),
];
admin_render('dashboard', ['counts' => $counts, 'flash' => flash_pull()], 'Tableau de bord');
