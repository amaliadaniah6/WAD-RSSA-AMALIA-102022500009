<?php
require_once __DIR__ . '/../../includes/auth_check.php';

// Fitur pencarian & filter tipe
$cari = trim($_GET['cari'] ?? '');
$tipe = $_GET['tipe'] ?? '';

$sql = "SELECT * FROM ticket_categories WHERE 1=1";
$params = [];
if ($cari !== '') {
    $sql .= " AND (nama_tiket LIKE ? OR benefit LIKE ?)";
    $params[] = "%$cari%";
    $params[] = "%$cari%";
}
if ($tipe !== '') {
    $sql .= " AND tipe = ?";
    $params[] = $tipe;
}
$sql .= " ORDER BY harga ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tiket = $stmt->fetchAll();

$page_title = 'Tiket & Kategori';
include __DIR__ . '/../../includes/header.php';
$flash = get_flash();
?>
<div class="container-fluid">
    <div class="row">
        <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Tiket &amp; Kategori</h4>
                <a href="create.php" class="btn btn-primary">+ Tambah Tiket</a>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['msg']) ?></div>
            <?php endif; ?>

            <form method="get" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama / benefit..." value="<?= e($cari) ?>">
                </div>
                <div class="col-md-3">
                    <select name="tipe" class="form-select">
                        <option value="">Semua Tipe</option>
                        <?php foreach (['Early Bird', 'VIP', 'Regular'] as $t): ?>
                            <option value="<?= $t ?>" <?= $tipe === $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100">Cari</button>
                </div>
            </form>

            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Tiket</th>
                                <th>Tipe</th>
                                <th>Harga</th>
                                <th>Kuota</th>
                                <th>Benefit</th>
                                <th style="width:150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$tiket): ?>
                            <tr><td colspan="7" class="text-center text-muted">Data tiket tidak ditemukan.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($tiket as $i => $t): ?>
                            <?php
                            $warna = ['Early Bird' => 'success', 'VIP' => 'warning', 'Regular' => 'secondary'][$t['tipe']];
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($t['nama_tiket']) ?></td>
                                <td><span class="badge bg-<?= $warna ?>"><?= e($t['tipe']) ?></span></td>
                                <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                                <td><?= (int) $t['kuota'] ?></td>
                                <td><?= nl2br(e($t['benefit'])) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="delete.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Yakin hapus tiket ini?')">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
