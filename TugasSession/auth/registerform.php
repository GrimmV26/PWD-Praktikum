<?php
require_once __DIR__ . '/session.php';

redirectIfAuthenticated('../index.php');

$flash = getAuthFlash();
$old = $_SESSION['old_register'] ?? [];
unset($_SESSION['old_register']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="auth-page">

    <div class="container auth-container">

        <h1>Register</h1>

        <p class="auth-subtitle">
            Buat akun baru untuk mengakses Perpustakaan.
        </p>

        <?php if ($flash): ?>
            <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="post">

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" value="<?= e($old['nama'] ?? '') ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    placeholder="Masukkan username" value="<?= e($old['username'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary btn-block">
                Register
            </button>

        </form>

        <p class="auth-link">
            Sudah punya akun? <a href="loginform.php">Login</a>
        </p>

    </div>

</body>

</html>
