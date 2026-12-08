<?php
require_once __DIR__ . "/../controller/buku.php";

$bukuModel = new Buku();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$buku = null;

if ($isEdit) {
    $result = $bukuModel->getBukuById($id);
    $buku = $result[0] ?? null;
    if (!$buku) {
        header('Location: ../index.php');
        exit;
    }
}

if (isset($_POST['submit'])) {
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $penulis = trim((string) ($_POST['penulis'] ?? ''));
    $edisi = trim((string) ($_POST['edisi'] ?? ''));
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

    $gambar = '';
    if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../images/' . $gambar);
    }

    $data = [
        'judul' => $judul,
        'penulis' => $penulis,
        'edisi' => $edisi,
        'stok' => $stok,
        'deskripsi' => $deskripsi,
        'gambar' => $gambar,
    ];

    if ($bukuModel->addBuku($data)) {
        echo "<script>alert('Data berhasil disimpan'); window.location.href='../index.php';</script>";
        exit;
    }
}

if (isset($_POST['update']) && $isEdit) {
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $penulis = trim((string) ($_POST['penulis'] ?? ''));
    $edisi = trim((string) ($_POST['edisi'] ?? ''));
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
    $gambar = $buku['gambar'] ?? '';

    if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $newGambar = time() . '_' . basename($_FILES['gambar']['name']);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../images/' . $newGambar)) {
            if ($gambar !== '' && is_file(__DIR__ . '/../images/' . basename($gambar))) {
                @unlink(__DIR__ . '/../images/' . basename($gambar));
            }
            $gambar = $newGambar;
        }
    }

    $data = [
        'judul' => $judul,
        'penulis' => $penulis,
        'edisi' => $edisi,
        'stok' => $stok,
        'deskripsi' => $deskripsi,
        'gambar' => $gambar,
    ];

    if ($bukuModel->updateBuku($id, $data)) {
        echo "<script>alert('Data berhasil diupdate'); window.location.href='../index.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> | libdb</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="top-bar">
      <a href="../index.php" class="brand">lib<span>db</span></a>
      <span class="brand-tag">// Database Perpustakaan</span>
    </div>

    <div class="vn-box" style="max-width: 680px; margin: 0 auto;">
      <div class="vn-box-header">
        <h1><?= $isEdit ? 'Edit Buku (b' . $id . ')' : '+ Tambah Buku Baru' ?></h1>
        <a href="../index.php" class="btn">&laquo; Kembali</a>
      </div>

      <div class="vn-box-body">
        <form method="post" enctype="multipart/form-data" class="vn-form">
          <div class="form-row">
            <div class="form-group">
              <label for="judul">Judul Buku</label>
              <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku" value="<?= e($buku['judul'] ?? '') ?>" required>
            </div>

            <div class="form-group">
              <label for="penulis">Penulis</label>
              <input type="text" id="penulis" name="penulis" placeholder="Masukkan nama penulis" value="<?= e($buku['penulis'] ?? '') ?>" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="edisi">Edisi Buku</label>
              <input type="text" id="edisi" name="edisi" placeholder="Contoh: Edisi Revisi ke-2" value="<?= e($buku['edisi'] ?? 'Edisi ke-1') ?>" required>
            </div>

            <div class="form-group">
              <label for="stok">Jumlah Stok</label>
              <input type="number" id="stok" name="stok" min="0" value="<?= (int) ($buku['stok'] ?? 1) ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label for="gambar">Sampul Buku (Opsional)</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">
            <?php if ($isEdit && !empty($buku['gambar']) && is_file(__DIR__ . '/../images/' . basename($buku['gambar']))): ?>
              <div style="margin-top: 8px;">
                <img src="../images/<?= e(basename($buku['gambar'])) ?>" alt="Sampul saat ini" class="cover-thumb">
                <small class="muted">Kosongkan jika tidak ingin mengganti sampul.</small>
              </div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi buku" required><?= e($buku['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" name="<?= $isEdit ? 'update' : 'submit' ?>" class="btn btn-primary">
              <?= $isEdit ? 'Update Buku' : 'Simpan Buku' ?>
            </button>
            <a href="../index.php" class="btn">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
