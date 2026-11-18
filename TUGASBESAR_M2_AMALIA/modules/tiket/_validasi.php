<?php
// Ambil & validasi input form tiket. Mengembalikan [$data, $errors]
function ambil_input_tiket() {
    $data = [
        'nama_tiket' => trim($_POST['nama_tiket'] ?? ''),
        'tipe'       => $_POST['tipe'] ?? 'Regular',
        'harga'      => $_POST['harga'] ?? '',
        'kuota'      => $_POST['kuota'] ?? '',
        'benefit'    => trim($_POST['benefit'] ?? ''),
    ];
    $errors = [];

    if ($data['nama_tiket'] === '')
        $errors[] = 'Nama tiket wajib diisi.';
    if (!in_array($data['tipe'], ['Early Bird', 'VIP', 'Regular'], true))
        $errors[] = 'Tipe tiket tidak valid.';
    if (!is_numeric($data['harga']) || $data['harga'] < 0)
        $errors[] = 'Harga harus berupa angka dan tidak boleh negatif.';
    if (!ctype_digit((string) $data['kuota']))
        $errors[] = 'Kuota harus berupa bilangan bulat (0 atau lebih).';

    return [$data, $errors];
}
