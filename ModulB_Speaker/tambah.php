<?php
require '../koneksi.php';
$error = [];
$nama = $keahlian = $institusi = $portofolio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama'] ?? '');
    $keahlian   = trim($_POST['keahlian'] ?? '');
    $institusi  = trim($_POST['institusi'] ?? '');
    $portofolio = trim($_POST['portofolio'] ?? '');

    if ($nama === '')      $error[] = 'Nama wajib diisi.';
    if ($keahlian === '')  $error[] = 'Profil keahlian wajib diisi.';
    if ($institusi === '') $error[] = 'Riwayat institusi wajib diisi.';
    if ($portofolio !== '' && !filter_var($portofolio, FILTER_VALIDATE_URL)) {
        $error[] = 'Tautan portofolio tidak valid (harus diawali http:// atau https://).';
    }

    if (empty($error)) {
        try {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO speakers (nama, keahlian, institusi, portofolio) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $keahlian, $institusi, $portofolio);
            mysqli_stmt_execute($stmt);
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error[] = 'Data gagal disimpan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Speaker</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <h1>Tambah Speaker</h1>

    <?php if (!empty($error)): ?>
      <div class="alert error">
        <ul>
          <?php foreach ($error as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required>

      <label>Profil Keahlian</label>
      <input type="text" name="keahlian" value="<?= htmlspecialchars($keahlian) ?>" required>

      <label>Riwayat Institusi</label>
      <input type="text" name="institusi" value="<?= htmlspecialchars($institusi) ?>" required>

      <label>Tautan Portofolio (opsional)</label>
      <input type="url" name="portofolio" value="<?= htmlspecialchars($portofolio) ?>" placeholder="https://...">

      <button type="submit">Simpan</button>
      <a href="index.php" class="btn">Batal</a>
    </form>
  </div>
</body>
</html>