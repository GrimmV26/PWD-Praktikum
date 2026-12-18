<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../model/database.php';

redirectIfAuthenticated('../index.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registerform.php');
    exit;
}

$nama = trim((string) ($_POST['nama'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['old_register'] = [
    'nama' => $nama,
    'username' => $username,
];

if ($nama === '' || $username === '' || $password === '') {
    setAuthFlash('error', 'Semua field wajib diisi.');
    header('Location: registerform.php');
    exit;
}

if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
    setAuthFlash('error', 'Username harus 3-50 karakter dan hanya boleh huruf, angka, atau underscore (_).');
    header('Location: registerform.php');
    exit;
}

if (strlen($password) < 6) {
    setAuthFlash('error', 'Password minimal 6 karakter.');
    header('Location: registerform.php');
    exit;
}

$db = new Database();
$mysqli = $db->getConnection();

$checkStmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
if (!$checkStmt) {
    setAuthFlash('error', 'Terjadi kesalahan pada server.');
    header('Location: registerform.php');
    exit;
}

$checkStmt->bind_param('s', $username);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$existingUser = $checkResult ? $checkResult->fetch_assoc() : null;
$checkStmt->close();

if ($existingUser) {
    setAuthFlash('error', 'Username sudah terdaftar.');
    header('Location: registerform.php');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$insertStmt = $mysqli->prepare('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
if (!$insertStmt) {
    setAuthFlash('error', 'Terjadi kesalahan saat menyimpan akun.');
    header('Location: registerform.php');
    exit;
}

$insertStmt->bind_param('sss', $nama, $username, $hashedPassword);
$saved = $insertStmt->execute();
$insertStmt->close();

if (!$saved) {
    setAuthFlash('error', 'Registrasi gagal. Silakan coba lagi.');
    header('Location: registerform.php');
    exit;
}

unset($_SESSION['old_register']);
setAuthFlash('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
header('Location: loginform.php');
exit;
