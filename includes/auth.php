<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin(string $redirectTo = ''): void
{
    if (!isLoggedIn()) {
        $back = $redirectTo ?: BASE_URL . '/login.php';
        header('Location: ' . $back);
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/cabinet/index.php');
        exit;
    }
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role_slug'];
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function getCurrentUser(): ?array
{
    if (!isLoggedIn()) return null;
    $db   = getDB();
    $stmt = $db->prepare(
        "SELECT u.*, r.slug AS role_slug
         FROM users u
         JOIN roles r ON u.role_id = r.id
         WHERE u.id = ?"
    );
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Ошибка безопасности. Пожалуйста, обновите страницу и попробуйте снова.');
    }
}
