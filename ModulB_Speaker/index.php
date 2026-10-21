<?php
require '../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM speakers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Speaker</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container lebar">
    <h1>Daftar Speaker</h1>
    <table>
      <tr><th>No</th><th>Nama</th><th>Keahlian</th><th>Institusi</th><th>Portofolio</th><th>Aksi</th></tr>
      <?php $no = 1; foreach ($data as $s): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($s['nama']) ?></td>
        <td><?= htmlspecialchars($s['keahlian']) ?></td>
        <td><?= htmlspecialchars($s['institusi']) ?></td>
        <td>
          <?php if ($s['portofolio']): ?>
            <a href="<?= htmlspecialchars($s['portofolio']) ?>" target="_blank" rel="noopener">Lihat</a>
          <?php else: ?>-<?php endif; ?>
        </td>
        <td>
          <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-kecil">Edit</a>
          <a href="hapus.php?id=<?= $s['id'] ?>" class="btn btn-kecil btn-hapus"
             onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <a href="tambah.php" class="btn">+ Tambah Speaker</a>
    <a href="../index.php" class="btn">Menu Utama</a>
  </div>
</body>
</html>