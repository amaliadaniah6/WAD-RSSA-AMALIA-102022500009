<?php
// GET /api/stats.php -> ringkasan jumlah data (JSON)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = [];
foreach (['events', 'speakers', 'ticket_categories', 'participants'] as $tabel) {
    $data[$tabel] = (int) $pdo->query("SELECT COUNT(*) FROM $tabel")->fetchColumn();
}

echo json_encode(['status' => 'success', 'data' => $data]);
