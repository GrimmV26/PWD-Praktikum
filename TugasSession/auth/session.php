<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'username' => (string) ($_SESSION['username'] ?? ''),
        'nama' => (string) ($_SESSION['nama'] ?? ''),
    ];
}

function setAuthFlash(string $type, string $message): void {
    $_SESSION['auth_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getAuthFlash(): ?array {
    if (empty($_SESSION['auth_flash'])) {
        return null;
    }

    $flash = $_SESSION['auth_flash'];
    unset($_SESSION['auth_flash']);
    return $flash;
}

function loginUser(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = (string) ($user['username'] ?? '');
    $_SESSION['nama'] = (string) ($user['nama'] ?? '');
}

function logoutUser(string $redirectUrl = 'loginform.php?status=logout'): void {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
    header('Location: ' . $redirectUrl);
    exit;
}

function requireLogin(string $loginUrl = 'auth/loginform.php'): void {
    if (!isLoggedIn()) {
        setAuthFlash('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        header('Location: ' . $loginUrl);
        exit;
    }
}

function redirectIfAuthenticated(string $homeUrl = '../index.php'): void {
    if (isLoggedIn()) {
        header('Location: ' . $homeUrl);
        exit;
    }
}

$scriptPath = isset($_SERVER['SCRIPT_FILENAME']) ? realpath($_SERVER['SCRIPT_FILENAME']) : false;
if ($scriptPath !== false && strcasecmp($scriptPath, __FILE__) === 0) {
    if (isset($_GET['logout']) || isset($_POST['logout']) || (($_GET['action'] ?? '') === 'logout')) {
        logoutUser('loginform.php?status=logout');
    }

    if (isLoggedIn()) {
        header('Location: ../index.php');
        exit;
    }

    header('Location: loginform.php');
    exit;
}
