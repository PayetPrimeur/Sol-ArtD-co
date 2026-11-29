<?php
declare(strict_types=1);

function site_texts_map(bool $reload = false): array
{
    static $map = null;
    if ($map === null || $reload) {
        $map = [];
        try {
            foreach (db()->query('SELECT slot, fr, en FROM site_texts') as $r) $map[$r['slot']] = ['fr' => (string)$r['fr'], 'en' => (string)$r['en']];
        } catch (Throwable) {
            $map = [];
        }
    }
    return $map;
}

function site_text_save(string $slot, string $fr, string $en): void
{
    $pdo = db();
    $pdo->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_texts (slot, fr, en, updated_at) VALUES (?, ?, ?, ?)')->execute([$slot, $fr, $en, now()]);
    site_texts_map(true);
}

function site_text_reset(string $slot): void
{
    db()->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
    site_texts_map(true);
}
