<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../model/database.php';

redirectIfAuthenticated('../index.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginform.php');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['old_login_username'] = $username;

if ($username === '' || $password === '') {
    setAuthFlash('error', 'Username dan password wajib diisi.');
    header('Location: loginform.php');
    exit;
}

$db = new Database();
$mysqli = $db->getConnection();

$stmt = $mysqli->prepare('SELECT id, nama, username, password FROM users WHERE username = ? LIMIT 1');
if (!$stmt) {
    setAuthFlash('error', 'Terjadi kesalahan pada server.');
    header('Location: loginform.php');
    exit;
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    setAuthFlash('error', 'Username atau password salah.');
    header('Location: loginform.php');
    exit;
}

unset($_SESSION['old_login_username']);
loginUser($user);

header('Location: ../index.php');
exit;
