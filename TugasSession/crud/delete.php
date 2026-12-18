<?php
require_once __DIR__ . '/../auth/session.php';
requireLogin('../auth/loginform.php');
require_once __DIR__ . '/../controller/buku.php';

$buku = new Buku();

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $existing = $buku->getBukuById($id);
    if (!empty($existing[0]['gambar'])) {
        $filePath = __DIR__ . '/../images/' . basename($existing[0]['gambar']);
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }

    $buku->deleteBuku($id);

    echo "<script>alert('Data berhasil dihapus'); window.location.href='../index.php';</script>";
} else {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='../index.php';</script>";
}
