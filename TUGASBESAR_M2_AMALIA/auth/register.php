<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) redirect('/dashboard/');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirmasi'] ?? '';

    if ($nama === '')                               $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 6)                      $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirm)                     $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $errors[] = 'Email sudah terdaftar.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT)]);
            set_flash('success', 'Registrasi berhasil, silakan login.');
            redirect('/auth/login.php');
        }
    }
}

$page_title = 'Register';
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-box">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">Registrasi</h4>
            <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
            <form method="post">
                <div class="mb-3"><label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= e($_POST['nama'] ?? '') ?>" required></div>
                <div class="mb-3"><label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required></div>
                <div class="mb-3"><label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" class="form-control" required></div>
                <button class="btn btn-success w-100">Daftar</button>
            </form>
            <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
