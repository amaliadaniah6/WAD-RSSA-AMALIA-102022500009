<?php
// Include file ini di halaman yang butuh login
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    set_flash('warning', 'Silakan login terlebih dahulu.');
    redirect('/auth/login.php');
}
