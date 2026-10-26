<?php
require '../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM peserta ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Peserta</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container lebar">
    <h1>Daftar Peserta</h1>
    <table>
      <tr><th>No</th><th>Nama</th><th>Kampus</th><th>Prodi</th><th>Kontak</th><th>Email</th><th>Aksi</th></tr>
      <?php $no = 1; foreach ($data as $p): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= htmlspecialchars($p['kampus']) ?></td>
        <td><?= htmlspecialchars($p['prodi']) ?></td>
        <td><?= htmlspecialchars($p['kontak']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td>
          <div class="aksi">
            <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-kecil">Edit</a>
            <a href="hapus.php?id=<?= $p['id'] ?>" class="btn btn-kecil btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <div class="aksi-form">
      <a href="../index.php" class="btn">Menu Utama</a>
      <a href="form.html" class="btn">Tambah Peserta</a>
    </div>
  </div>
</body>
</html>