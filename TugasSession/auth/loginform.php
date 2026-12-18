<?php
require_once __DIR__ . '/session.php';

redirectIfAuthenticated('../index.php');

$flash = getAuthFlash();
if (!$flash && ($_GET['status'] ?? '') === 'logout') {
    $flash = [
        'type' => 'success',
        'message' => 'Anda telah berhasil logout.',
    ];
}

$oldUsername = (string) ($_SESSION['old_login_username'] ?? '');
unset($_SESSION['old_login_username']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="auth-page">

    <div class="container auth-container">

        <h1>Login</h1>

        <p class="auth-subtitle">
            Masuk untuk mengelola koleksi buku Perpustakaan.
        </p>

        <?php if ($flash): ?>
            <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    placeholder="Masukkan username" value="<?= e($oldUsername) ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary btn-block">
                Login
            </button>

        </form>

        <p class="auth-link">
            Belum punya akun? <a href="registerform.php">Register</a>
        </p>

    </div>

</body>

</html>
