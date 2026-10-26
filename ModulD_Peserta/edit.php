<?php
require '../koneksi.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM peserta WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$p) { header('Location: index.php'); exit; }

$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                "UPDATE peserta SET nama=?, kampus=?, prodi=?, kontak=?, email=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssssi", $nama, $kampus, $prodi, $kontak, $email, $id);
            mysqli_stmt_execute($stmt);
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error[] = 'Email sudah dipakai peserta lain atau data gagal disimpan.';
        }
    }
    $p = array_merge($p, compact('nama', 'kampus', 'prodi', 'kontak', 'email'));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Peserta</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <h1>Edit Peserta</h1>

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
      <input type="hidden" name="id" value="<?= $id ?>">

      <label>Nama Lengkap</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']) ?>" required>

      <label>Asal Kampus</label>
      <input type="text" name="kampus" value="<?= htmlspecialchars($p['kampus']) ?>" required>

      <label>Program Studi</label>
      <input type="text" name="prodi" value="<?= htmlspecialchars($p['prodi']) ?>" required>

      <label>Nomor Kontak</label>
      <input type="tel" name="kontak" value="<?= htmlspecialchars($p['kontak']) ?>" required>

      <label>Email Aktif</label>
      <input type="email" name="email" value="<?= htmlspecialchars($p['email']) ?>" required>

      <div class="aksi-form">
      <a href="index.php" class="btn">Batal</a>
      <button type="submit">Simpan</button>
    </div>
    </form>
  </div>
</body>
</html>