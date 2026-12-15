<?php
// includes/auth.php
session_start();
require __DIR__ . '/config.php';

function login(string $username, string $password): bool
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }
    return false;
}

function logout(): void
{
    $_SESSION = [];
    session_destroy();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}