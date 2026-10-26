<?php
require '../koneksi.php';
$error = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.html');
    exit;
}

$nama   = trim($_POST['nama'] ?? '');
$kampus = trim($_POST['kampus'] ?? '');
$prodi  = trim($_POST['prodi'] ?? '');
$kontak = trim($_POST['kontak'] ?? '');
$email  = trim($_POST['email'] ?? '');

if ($nama === '')   $error[] = 'Nama wajib diisi.';
if ($kampus === '') $error[] = 'Asal kampus wajib diisi.';
if ($prodi === '')  $error[] = 'Program studi wajib diisi.';
if (!preg_match('/^[0-9]{10,15}$/', $kontak)) $error[] = 'Nomor kontak harus 10-15 digit angka.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error[] = 'Format email tidak valid.';

if (empty($error)) {
    try {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO peserta (nama, kampus, prodi, kontak, email) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $kampus, $prodi, $kontak, $email);
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        $error[] = 'Email sudah terdaftar atau data gagal disimpan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil Pendaftaran</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">

    <?php if (!empty($error)): ?>
      <h1>Pendaftaran Gagal</h1>
      <div class="alert error">
        <ul>
          <?php foreach ($error as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

    <?php else: ?>
      <h1>Pendaftaran Berhasil</h1>
      <div class="alert success">Data peserta berhasil disimpan.</div>

      <table>
        <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($nama) ?></td></tr>
        <tr><th>Asal Kampus</th><td><?= htmlspecialchars($kampus) ?></td></tr>
        <tr><th>Program Studi</th><td><?= htmlspecialchars($prodi) ?></td></tr>
        <tr><th>Nomor Kontak</th><td><?= htmlspecialchars($kontak) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
      </table>
    <?php endif; ?>

    <div class="aksi-form kanan">
      <a href="index.php" class="btn">Selesai</a>
    </div>
  </div>
</body>
</html>