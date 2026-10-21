<?php
require '../koneksi.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM speakers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$s = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$s) { header('Location: index.php'); exit; }

$error = [];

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
                "UPDATE speakers SET nama=?, keahlian=?, institusi=?, portofolio=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $nama, $keahlian, $institusi, $portofolio, $id);
            mysqli_stmt_execute($stmt);
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error[] = 'Data gagal disimpan.';
        }
    }
    $s = array_merge($s, compact('nama', 'keahlian', 'institusi', 'portofolio'));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Speaker</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <h1>Edit Speaker</h1>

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
      <input type="text" name="nama" value="<?= htmlspecialchars($s['nama']) ?>" required>

      <label>Profil Keahlian</label>
      <input type="text" name="keahlian" value="<?= htmlspecialchars($s['keahlian']) ?>" required>

      <label>Riwayat Institusi</label>
      <input type="text" name="institusi" value="<?= htmlspecialchars($s['institusi']) ?>" required>

      <label>Tautan Portofolio (opsional)</label>
      <input type="url" name="portofolio" value="<?= htmlspecialchars($s['portofolio'] ?? '') ?>">

      <button type="submit">Simpan</button>
      <a href="index.php" class="btn">Batal</a>
    </form>
  </div>
</body>
</html>