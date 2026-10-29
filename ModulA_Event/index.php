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
</head>
<body>
  <div class="container lebar">
    <h1>Modul Master Event</h1>
    <p class="sub">Kelola data event &amp; workshop</p>

    <table>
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
        <td>
          <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil">Edit</a>
          <a href="hapus.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil btn-hapus"
             onclick="return confirm('Yakin hapus event ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    <a href="tambah.php" class="btn">Tambah Event</a>
    <a href="../index.php" class="btn">Menu Utama</a>
  </div>
</body>
</html>