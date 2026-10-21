<?php
require '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM events WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    // Biasanya karena event ini sudah dipakai tabel lain (tiket, dll.)
    die('Event tidak bisa dihapus karena masih dipakai data lain. <a href="index.php">Kembali</a>');
}

header('Location: index.php');
exit;