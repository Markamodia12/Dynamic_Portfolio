<?php
require_once __DIR__ . '/session.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function redirect_if_logged_in(): void
{
    if (current_user()) {
        header('Location: index.php');
        exit;
    }
}

function user_initials(string $fullName): string
{
    $parts = preg_split('/\s+/', trim($fullName));
    $initials = '';
    foreach ($parts as $part) {
        if ($part !== '') {
            $initials .= strtoupper($part[0]);
        }
        if (strlen($initials) === 2) {
            break;
        }
    }
    return $initials ?: 'U';
}

function sanitize(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


