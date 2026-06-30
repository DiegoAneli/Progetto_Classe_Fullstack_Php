<?php

require_once __DIR__ . '/../config/config.php';

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
    if (\App\Session::isExpired(1800)) {
        \App\Session::destroy();
        header('Location: ' . BASE_URL . '/login?expired=1');
        exit;
    }
    $_SESSION['_last_activity'] = time();
}

function requireAdmin(): void
{
    requireLogin();
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id'    => $_SESSION['user_id'],
        'name'  => $_SESSION['user_name']  ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'role'  => $_SESSION['user_role']  ?? 'client',
    ];
}

function logout(): void
{
    \App\Session::destroy();
    header('Location: ' . BASE_URL . '/');
    exit;
}
