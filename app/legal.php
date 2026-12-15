<?php
declare(strict_types=1);

function legal(string $k): string
{
    $v = trim((string)(config('legal', [])[$k] ?? ''));
    if ($v === '' && $k === 'company') return site('name');
    if ($v === '' && $k === 'siren') return '106 230 568';   // indiqué sur le flyer de la cliente
    if ($v === '' && $k === 'address') return site_address();
    if ($v === '' && $k === 'dpo_email') return (string)config('contact_email', '') ?: site('email');
    return $v;
}

function legal_or_todo(string $k): string
{
    $v = legal($k);
    if ($v === '' && !show_notes()) return '';
    return $v !== '' ? e($v) : '<span class="todo">' . e('à compléter') . '</span>';
}
