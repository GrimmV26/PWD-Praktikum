<?php
require_once __DIR__ . "/controller/buku.php";

$bukuModel = new Buku();
$datas = $bukuModel->getAllBuku();
$q = trim((string) ($_GET['q'] ?? ''));

if ($q !== '') {
    $qLower = strtolower($q);
    $datas = array_values(array_filter($datas, static function ($row) use ($qLower) {
        return strpos(strtolower($row['judul'] ?? ''), $qLower) !== false
            || strpos(strtolower($row['penulis'] ?? ''), $qLower) !== false
            || strpos(strtolower($row['edisi'] ?? ''), $qLower) !== false
            || strpos(strtolower($row['deskripsi'] ?? ''), $qLower) !== false;
    }));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Buku Perpustakaan</title>
  <link rel="stylesheet" href="crud/style.css">
</head>
<body>
  <div class="container">

    <div class="page-intro">
      <h1>Data Buku Perpustakaan</h1>
      <p>Kelola koleksi buku perpustakaan di sini. Tambahkan buku baru, perbarui stok atau edisi, maupun hapus buku yang ada.</p>
    </div>

    <div class="toolbar">
      <a href="crud/form.php" class="btn btn-primary">+ Tambah Buku</a>

      <form method="get" action="index.php" class="search-form">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari judul, penulis, atau edisi...">
        <button type="submit" class="btn">Cari</button>
        <?php if ($q !== ''): ?>
          <a href="index.php" class="btn">Reset</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="vn-box">
      <div class="table-wrap">
        <table class="vn-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Judul</th>
              <th>Penulis</th>
              <th>Edisi</th>
              <th>Stok</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($datas)): ?>
              <tr>
                <td colspan="8" style="text-align:center; padding: 24px; color: var(--muted);">
                  Belum ada data buku.
                </td>
              </tr>
            <?php else: ?>
              <?php $i = 1; foreach ($datas as $data): ?>
                <?php
                  $stok = (int) ($data['stok'] ?? 0);
                  $stokClass = $stok <= 0 ? 'stock-empty' : ($stok <= 3 ? 'stock-low' : 'stock-ok');
                ?>
                <tr>
                  <td class="col-no"><?= $i++ ?></td>
                  <td>
                    <?php if (!empty($data['gambar']) && is_file(__DIR__ . '/images/' . basename($data['gambar']))): ?>
                      <img src="images/<?= e(basename($data['gambar'])) ?>" alt="<?= e($data['judul']) ?>" class="cover-thumb">
                    <?php else: ?>
                      <div class="cover-placeholder">
                        <b>b<?= (int) $data['id'] ?></b>
                        <span><?= e($data['judul']) ?></span>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td class="book-title"><?= e($data['judul']) ?></td>
                  <td><?= e($data['penulis']) ?></td>
                  <td><span class="edition-badge"><?= e($data['edisi'] ?? '-') ?></span></td>
                  <td><span class="stock-badge <?= $stokClass ?>"><?= $stok ?></span></td>
                  <td class="desc-cell"><?= e($data['deskripsi']) ?></td>
                  <td class="aksi-cell">
                    <div class="aksi-group">
                      <a href="crud/form.php?id=<?= (int) $data['id'] ?>" class="btn btn-sm">Edit</a>
                      <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus buku &quot;<?= e($data['judul']) ?>&quot;?')" style="display:inline; margin:0;">
                        <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
