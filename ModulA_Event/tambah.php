<?php
require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori  = $_POST['kategori'];
    $silabus   = trim($_POST['silabus']);
    $durasi    = (int)$_POST['durasi_sesi'];

    if (!in_array($kategori, ['Teknologi', 'Bisnis'])) {
        die('Kategori tidak valid.');
    }

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO events (judul_event, deskripsi, kategori, silabus, durasi_menit) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssssi', $judul, $deskripsi, $kategori, $silabus, $durasi);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Event</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    label { display:block; margin-top:12px; font-weight:bold; }
    input[type=text], input[type=number], select, textarea { width:100%; padding:8px; box-sizing:border-box; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Tambah Event</h1>
    <form method="post">
      <label>Judul Event</label>
      <input type="text" name="judul" required maxlength="150">

      <label>Deskripsi</label>
      <textarea name="deskripsi" rows="3"></textarea>

      <label>Kategori</label>
      <select name="kategori" required>
        <option value="Teknologi">Teknologi</option>
        <option value="Bisnis">Bisnis</option>
      </select>

      <label>Silabus</label>
      <textarea name="silabus" rows="4"></textarea>

      <label>Durasi Sesi (menit)</label>
      <input type="number" name="durasi_sesi" min="1" required>

      <br><br>
      <button type="submit" class="btn">Simpan</button>
      <a href="index.php" class="btn">Batal</a>
    </form>
  </div>
</body>
</html>