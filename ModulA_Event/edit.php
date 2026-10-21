<?php
require '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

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
        "UPDATE events SET judul_event=?, deskripsi=?, kategori=?, silabus=?, durasi_menit=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssii', $judul, $deskripsi, $kategori, $silabus, $durasi, $id);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM events WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die('Data event tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Event</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    label { display:block; margin-top:12px; font-weight:bold; }
    input[type=text], input[type=number], select, textarea { width:100%; padding:8px; box-sizing:border-box; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Event</h1>
    <form method="post">
      <label>Judul Event</label>
      <input type="text" name="judul" required maxlength="150" value="<?= htmlspecialchars($data['judul_event']) ?>">

      <label>Deskripsi</label>
      <textarea name="deskripsi" rows="3"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

      <label>Kategori</label>
      <select name="kategori" required>
        <?php foreach (['Teknologi', 'Bisnis'] as $k) : ?>
          <option value="<?= $k ?>" <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
        <?php endforeach; ?>
      </select>

      <label>Silabus</label>
      <textarea name="silabus" rows="4"><?= htmlspecialchars($data['silabus']) ?></textarea>

      <label>Durasi Sesi (menit)</label>
      <input type="number" name="durasi_sesi" min="1" required value="<?= (int)$data['durasi_menit'] ?>">

      <br><br>
      <button type="submit" class="btn">Update</button>
      <a href="index.php" class="btn">Batal</a>
    </form>
  </div>
</body>
</html>