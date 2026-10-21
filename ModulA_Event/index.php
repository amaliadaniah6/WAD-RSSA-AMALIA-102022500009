<?php
require '../koneksi.php';
$hasil = mysqli_query($koneksi, "SELECT * FROM events ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modul Event</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    table.tbl { width:100%; border-collapse:collapse; margin-top:16px; }
    table.tbl th, table.tbl td { border:1px solid #ccc; padding:8px; text-align:left; vertical-align:top; }
    table.tbl th { background:#f0f0f0; }
    .aksi a, .aksi button { margin-right:6px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Modul Master Event</h1>
    <p class="sub">Kelola data event &amp; workshop</p>
    <a href="tambah.php" class="btn">+ Tambah Event</a>
    <a href="../index.php" class="btn">Kembali ke Menu</a>

    <table class="tbl">
      <tr>
        <th>No</th><th>Judul</th><th>Kategori</th><th>Durasi</th><th>Silabus</th><th>Aksi</th>
      </tr>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) : ?>
      <tr>
        <td><?= $no++ ?></td>
        <td>
          <strong><?= htmlspecialchars($row['judul_event']) ?></strong><br>
          <small><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></small>
        </td>
        <td><?= htmlspecialchars($row['kategori']) ?></td>
        <td><?= (int)$row['durasi_menit'] ?> menit</td>
        <td><?= nl2br(htmlspecialchars($row['silabus'])) ?></td>
        <td class="aksi">
          <a href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
          <a href="hapus.php?id=<?= (int)$row['id'] ?>"
             onclick="return confirm('Yakin hapus event ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>