<?php
require_once __DIR__ . '/../includes/auth_check.php';

// Ambil ringkasan data
$total = [];
foreach (['events' => 'Event', 'speakers' => 'Narasumber', 'ticket_categories' => 'Kategori Tiket', 'participants' => 'Peserta'] as $tabel => $label) {
    $total[$label] = $pdo->query("SELECT COUNT(*) FROM $tabel")->fetchColumn();
}

$event_terbaru = $pdo->query("SELECT nama_event, lokasi, tanggal_mulai, status FROM events ORDER BY created_at DESC LIMIT 5")->fetchAll();

$page_title = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-md-10 p-4">
            <h4 class="mb-4">Dashboard</h4>
            <p>Selamat datang, <strong><?= e($_SESSION['user']['nama']) ?></strong>.</p>

            <div class="row mb-4">
                <?php foreach ($total as $label => $jumlah): ?>
                <div class="col-md-3 mb-3">
                    <div class="card card-stat text-center shadow-sm">
                        <div class="card-body">
                            <h2><?= $jumlah ?></h2>
                            <span class="text-muted"><?= $label ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">Event Terbaru</div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead><tr><th>Nama Event</th><th>Lokasi</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (!$event_terbaru): ?>
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data event.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($event_terbaru as $ev): ?>
                            <tr>
                                <td><?= e($ev['nama_event']) ?></td>
                                <td><?= e($ev['lokasi']) ?></td>
                                <td><?= e($ev['tanggal_mulai']) ?></td>
                                <td><span class="badge bg-secondary"><?= e($ev['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
