<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/session.php';

function find_user_by_username(PDO $pdo, string $username): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function create_user(PDO $pdo, string $username, string $password, string $fullName): int
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, full_name) VALUES (:username, :password, :full_name)');
    $stmt->execute([
        'username' => $username,
        'password' => $hash,
        'full_name' => $fullName,
    ]);
    return (int)$pdo->lastInsertId();
}

function authenticate(PDO $pdo, string $username, string $password): ?array
{
    $user = find_user_by_username($pdo, $username);
    if (!$user) {
        return null;
    }
    if (!password_verify($password, $user['password_hash'])) {
        return null;
    }
    unset($user['password_hash']);
    return $user;
}

function login_user(array $user): void
{
    $_SESSION['user'] = $user;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}


