
<?php
require_once "koneksi.php";

$pesan = "";
$editData = null;

function h($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

// Proses tambah, edit, dan hapus
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "simpan" || $aksi === "ubah") {
        $id = (int)($_POST["id"] ?? 0);
        $tipe = $_POST["tipe_tiket"] ?? "";
        $hargaInput = $_POST["harga"] ?? "";
        $kuotaInput = $_POST["kuota"] ?? "";
        $benefit = trim($_POST["benefit"] ?? "");

        $tipeValid = ["Early Bird", "VIP", "Regular"];

        if (
            !in_array($tipe, $tipeValid, true) ||
            !is_numeric($hargaInput) ||
            !is_numeric($kuotaInput) ||
            (float)$hargaInput < 0 ||
            (float)$kuotaInput < 0 ||
            (int)$kuotaInput != $kuotaInput ||
            ($aksi === "ubah" && $id < 1)
        ) {
            $pesan = "Data tidak valid. Periksa kembali isianmu.";
        } else {
            $harga = (float)$hargaInput;
            $kuota = (int)$kuotaInput;

            if ($aksi === "simpan") {
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO tickets
                    (tipe_tiket, harga, kuota, benefit)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt, "sdis", $tipe, $harga, $kuota, $benefit
                );
            } else {
                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE tickets
                    SET tipe_tiket = ?, harga = ?, kuota = ?, benefit = ?
                    WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $stmt, "sdisi", $tipe, $harga, $kuota, $benefit, $id
                );
            }

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header(
                    "Location: index.php?status=" .
                    ($aksi === "simpan" ? "ditambahkan" : "diubah")
                );
                exit;
            }

            $pesan = "Gagal menyimpan data tiket.";
            mysqli_stmt_close($stmt);
        }
    }

    if ($aksi === "hapus") {
        $id = (int)($_POST["id"] ?? 0);

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM tickets WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=dihapus");
            exit;
        }

        $pesan = "Gagal menghapus data tiket.";
        mysqli_stmt_close($stmt);
    }
}

// Pesan notifikasi
$status = $_GET["status"] ?? "";

if ($status === "ditambahkan") {
    $pesan = "Data tiket berhasil ditambahkan.";
} elseif ($status === "diubah") {
    $pesan = "Data tiket berhasil diperbarui.";
} elseif ($status === "dihapus") {
    $pesan = "Data tiket berhasil dihapus.";
}

// Ambil data untuk form edit
if (isset($_GET["edit"])) {
    $idEdit = (int)$_GET["edit"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM tickets WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($hasilEdit);

    mysqli_stmt_close($stmt);
}

// Pencarian tiket
$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    $keyword = "%" . $cari . "%";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM tickets
         WHERE tipe_tiket LIKE ? OR benefit LIKE ?
         ORDER BY id DESC"
    );

    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query(
        $conn,
        "SELECT * FROM tickets ORDER BY id DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul C - Tiket & Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div>
            <p class="label">EVENT WORKSHOP</p>
            <h1>Manajemen Tiket</h1>
            <p>Kelola jenis tiket, harga, kuota, dan benefit event.</p>
        </div>
    </header>

    <?php if ($pesan !== ""): ?>
        <div class="alert"><?= h($pesan) ?></div>
    <?php endif; ?>

    <section class="card">
        <h2><?= $editData ? "Edit Tiket" : "Tambah Tiket" ?></h2>

        <form action="index.php" method="POST">
            <input type="hidden" name="aksi"
                   value="<?= $editData ? "ubah" : "simpan" ?>">

            <?php if ($editData): ?>
                <input type="hidden" name="id"
                       value="<?= (int)$editData["id"] ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="tipe_tiket">Jenis Tiket</label>
                    <select id="tipe_tiket" name="tipe_tiket" required>
                        <option value="">-- Pilih jenis tiket --</option>

                        <?php
                        $pilihan = ["Early Bird", "Regular", "VIP"];

                        foreach ($pilihan as $jenis):
                            $selected = (
                                ($editData["tipe_tiket"] ?? "") === $jenis
                            ) ? "selected" : "";
                        ?>
                            <option value="<?= h($jenis) ?>" <?= $selected ?>>
                                <?= h($jenis) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Tiket (Rp)</label>
                    <input type="number" id="harga" name="harga"
                            min="0" step="1" required
                            placeholder="Contoh: 250000"
                            value="<?= h($editData["harga"] ?? "") ?>">
                </div>

                <div class="form-group">
                    <label for="kuota">Kuota Tiket</label>
                    <input type="number" id="kuota" name="kuota"
                           min="0" step="1" required
                           placeholder="Contoh: 100"
                           value="<?= h($editData["kuota"] ?? "") ?>">
                </div>

                <div class="form-group">
                    <label for="benefit">Benefit Tiket</label>
                    <textarea id="benefit" name="benefit"
                              placeholder="Contoh: Sertifikat, snack, merchandise"
                              required><?= h($editData["benefit"] ?? "") ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <?= $editData ? "Simpan Perubahan" : "Tambah Tiket" ?>
                </button>

                <?php if ($editData): ?>
                    <a href="index.php" class="btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="table-heading">
            <div>
                <h2>Daftar Tiket</h2>
                <p>Daftar kategori tiket yang tersimpan di database.</p>
            </div>

            <form method="GET" action="index.php" class="search-form">
                <input type="text" name="cari"
                       placeholder="Cari jenis tiket atau benefit"
                       value="<?= h($cari) ?>">

                <button type="submit" class="btn-primary">Cari</button>

                <?php if ($cari !== ""): ?>
                    <a href="index.php" class="btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Tiket</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th>Benefit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="ticket-name">
                                    <?= h($row["tipe_tiket"]) ?>
                                </span>
                            </td>
                            <td>
                                Rp <?= number_format(
                                    (float)$row["harga"], 0, ",", "."
                                ) ?>
                            </td>
                            <td>
                                <?= number_format((int)$row["kuota"], 0, ",", ".") ?>
                            </td>
                            <td><?= nl2br(h($row["benefit"] ?? "")) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-edit"
                                       href="index.php?edit=<?= (int)$row["id"] ?>">
                                        Edit
                                    </a>

                                    <form method="POST" action="index.php"
                                          onsubmit="return confirm('Yakin ingin menghapus tiket ini?')">
                                        <input type="hidden" name="aksi"
                                               value="hapus">
                                        <input type="hidden" name="id"
                                               value="<?= (int)$row["id"] ?>">

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data tiket.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        Modul C - Tiket & Kategori | Sistem Pengelolaan Event & Workshop
    </footer>

</div>

</body>
</html>
