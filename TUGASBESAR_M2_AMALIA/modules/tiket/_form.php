<?php
// Form bersama untuk create & edit. Variabel: $data (array), $errors (array), $aksi (teks tombol)
?>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger py-2"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nama Tiket</label>
        <input type="text" name="nama_tiket" class="form-control" value="<?= e($data['nama_tiket']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tipe Tiket</label>
        <select name="tipe" class="form-select" required>
            <?php foreach (['Early Bird', 'VIP', 'Regular'] as $t): ?>
                <option value="<?= $t ?>" <?= $data['tipe'] === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="harga" min="0" step="1000" class="form-control" value="<?= e($data['harga']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Kuota</label>
            <input type="number" name="kuota" min="0" class="form-control" value="<?= e($data['kuota']) ?>" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Fasilitas / Benefit</label>
        <textarea name="benefit" rows="4" class="form-control" placeholder="Contoh: Sertifikat, snack, merchandise"><?= e($data['benefit']) ?></textarea>
    </div>
    <button class="btn btn-primary"><?= e($aksi) ?></button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
