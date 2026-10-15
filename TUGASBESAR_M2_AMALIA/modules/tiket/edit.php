<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/_validasi.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM ticket_categories WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    set_flash('danger', 'Data tiket tidak ditemukan.');
    redirect('/modules/tiket/');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = ambil_input_tiket();

    if (!$errors) {
        $stmt = $pdo->prepare(
            "UPDATE ticket_categories SET nama_tiket = ?, tipe = ?, harga = ?, kuota = ?, benefit = ? WHERE id = ?"
        );
        $stmt->execute([$data['nama_tiket'], $data['tipe'], $data['harga'], $data['kuota'], $data['benefit'], $id]);
        set_flash('success', 'Tiket berhasil diperbarui.');
        redirect('/modules/tiket/');
    }
}

$aksi = 'Update';
$page_title = 'Edit Tiket';
include __DIR__ . '/../../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        <div class="col-md-10 p-4">
            <h4 class="mb-3">Edit Tiket</h4>
            <div class="card shadow-sm"><div class="card-body">
                <?php include __DIR__ . '/_form.php'; ?>
            </div></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
