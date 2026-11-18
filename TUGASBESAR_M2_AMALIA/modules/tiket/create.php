<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/_validasi.php';

$data   = ['nama_tiket' => '', 'tipe' => 'Regular', 'harga' => '', 'kuota' => '', 'benefit' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = ambil_input_tiket();

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO ticket_categories (nama_tiket, tipe, harga, kuota, benefit) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$data['nama_tiket'], $data['tipe'], $data['harga'], $data['kuota'], $data['benefit']]);
        set_flash('success', 'Tiket berhasil ditambahkan.');
        redirect('/modules/tiket/');
    }
}

$aksi = 'Simpan';
$page_title = 'Tambah Tiket';
include __DIR__ . '/../../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        <div class="col-md-10 p-4">
            <h4 class="mb-3">Tambah Tiket</h4>
            <div class="card shadow-sm"><div class="card-body">
                <?php include __DIR__ . '/_form.php'; ?>
            </div></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
