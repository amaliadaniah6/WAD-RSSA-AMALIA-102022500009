<?php
/*
 * RESTful API Tiket & Kategori (butuh login / session)
 *   GET    /api/tiket.php          -> semua tiket
 *   GET    /api/tiket.php?id=1     -> satu tiket
 *   POST   /api/tiket.php          -> tambah tiket   (body JSON)
 *   PUT    /api/tiket.php?id=1     -> ubah tiket     (body JSON)
 *   DELETE /api/tiket.php?id=1     -> hapus tiket
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

function kirim($code, $payload) {
    http_response_code($code);
    echo json_encode($payload);
    exit;
}

if (!is_logged_in()) {
    kirim(401, ['status' => 'error', 'message' => 'Unauthorized']);
}

$method = $_SERVER['REQUEST_METHOD'];
$id     = (int) ($_GET['id'] ?? 0);
$input  = json_decode(file_get_contents('php://input'), true) ?? [];

function valid_tiket($in) {
    $err = [];
    if (empty(trim($in['nama_tiket'] ?? ''))) $err[] = 'nama_tiket wajib diisi';
    if (!in_array($in['tipe'] ?? '', ['Early Bird', 'VIP', 'Regular'], true)) $err[] = 'tipe harus Early Bird/VIP/Regular';
    if (!isset($in['harga']) || !is_numeric($in['harga']) || $in['harga'] < 0) $err[] = 'harga tidak valid';
    if (!isset($in['kuota']) || !ctype_digit((string) $in['kuota'])) $err[] = 'kuota tidak valid';
    return $err;
}

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM ticket_categories WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            $row ? kirim(200, ['status' => 'success', 'data' => $row])
                 : kirim(404, ['status' => 'error', 'message' => 'Tiket tidak ditemukan']);
        }
        $rows = $pdo->query("SELECT * FROM ticket_categories ORDER BY harga ASC")->fetchAll();
        kirim(200, ['status' => 'success', 'data' => $rows]);

    case 'POST':
        if ($err = valid_tiket($input)) kirim(422, ['status' => 'error', 'message' => $err]);
        $stmt = $pdo->prepare("INSERT INTO ticket_categories (nama_tiket, tipe, harga, kuota, benefit) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([trim($input['nama_tiket']), $input['tipe'], $input['harga'], $input['kuota'], $input['benefit'] ?? '']);
        kirim(201, ['status' => 'success', 'message' => 'Tiket dibuat', 'id' => (int) $pdo->lastInsertId()]);

    case 'PUT':
        if (!$id) kirim(400, ['status' => 'error', 'message' => 'Parameter id wajib']);
        if ($err = valid_tiket($input)) kirim(422, ['status' => 'error', 'message' => $err]);
        $stmt = $pdo->prepare("UPDATE ticket_categories SET nama_tiket = ?, tipe = ?, harga = ?, kuota = ?, benefit = ? WHERE id = ?");
        $stmt->execute([trim($input['nama_tiket']), $input['tipe'], $input['harga'], $input['kuota'], $input['benefit'] ?? '', $id]);
        kirim(200, ['status' => 'success', 'message' => 'Tiket diperbarui']);

    case 'DELETE':
        if (!$id) kirim(400, ['status' => 'error', 'message' => 'Parameter id wajib']);
        $stmt = $pdo->prepare("DELETE FROM ticket_categories WHERE id = ?");
        $stmt->execute([$id]);
        kirim(200, ['status' => 'success', 'message' => 'Tiket dihapus']);

    default:
        kirim(405, ['status' => 'error', 'message' => 'Method tidak diizinkan']);
}
