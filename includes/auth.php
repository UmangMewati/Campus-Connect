<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0;
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id'              => (int)$_SESSION['user_id'],
        'full_name'       => $_SESSION['full_name'] ?? 'Student',
        'student_id'      => $_SESSION['student_id'] ?? '',
        'department'      => $_SESSION['department'] ?? 'GGITS',
        'graduation_year' => $_SESSION['graduation_year'] ?? '',
        'role'            => $_SESSION['role'] ?? 'student',
    ];
}

function requireLogin(string $redirect = 'index.php'): void
{
    if (!isLoggedIn()) {
        header('Location: login.php?redirect=' . urlencode($redirect));
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin('admin-dashboard.php');
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: index.php');
        exit;
    }
}