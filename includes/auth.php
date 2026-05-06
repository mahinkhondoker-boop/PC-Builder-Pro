<?php

require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) redirect('/login.php');
}

function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['user_type'] !== 'Admin') redirect('/dashboard.php');
}

function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['user_type'] === 'Admin';
}

function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function currentUserName(): string {
    return $_SESSION['user_name'] ?? 'Guest';
}

function currentUserType(): string {
    return $_SESSION['user_type'] ?? '';
}

function loginUser(array $user): void {
    $_SESSION['user_id']   = $user['user_id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email']= $user['email'];
    $_SESSION['user_type'] = $user['type'];
}

function logoutUser(): void {
    session_unset();
    session_destroy();
}
