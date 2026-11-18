<?php
require_once __DIR__ . '/../../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM ticket_categories WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Tiket berhasil dihapus.');
}
redirect('/modules/tiket/');
