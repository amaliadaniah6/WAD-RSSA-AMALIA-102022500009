-- Database Sistem Pengelolaan Event & Workshop
CREATE DATABASE IF NOT EXISTS event_workshop;
USE event_workshop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Modul 1: Master Event & Agenda
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_event VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    lokasi VARCHAR(150),
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status ENUM('draft','aktif','selesai') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE agendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    judul_sesi VARCHAR(150) NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME NOT NULL,
    ruangan VARCHAR(100),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Modul 2: Narasumber / Speaker
CREATE TABLE speakers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    instansi VARCHAR(100),
    bidang_keahlian VARCHAR(100),
    bio TEXT
);

CREATE TABLE event_speakers (
    event_id INT NOT NULL,
    speaker_id INT NOT NULL,
    PRIMARY KEY (event_id, speaker_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (speaker_id) REFERENCES speakers(id) ON DELETE CASCADE
);

-- Modul 3: Kategori Tiket & Benefit
CREATE TABLE ticket_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_tiket VARCHAR(100) NOT NULL,
    tipe ENUM('Early Bird','VIP','Regular') NOT NULL DEFAULT 'Regular',
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    kuota INT NOT NULL DEFAULT 0,
    benefit TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Modul 4: Direktori Peserta
CREATE TABLE participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20),
    instansi VARCHAR(100),
    event_id INT,
    ticket_category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE SET NULL,
    FOREIGN KEY (ticket_category_id) REFERENCES ticket_categories(id) ON DELETE SET NULL
);

-- Data contoh modul tiket
INSERT INTO ticket_categories (nama_tiket, tipe, harga, kuota, benefit) VALUES
('Early Bird Pass', 'Early Bird', 50000, 50, 'Sertifikat, snack, materi digital'),
('Regular Pass', 'Regular', 75000, 100, 'Sertifikat, snack, materi digital'),
('VIP Pass', 'VIP', 150000, 20, 'Sertifikat, makan siang, merchandise, kursi barisan depan, sesi tanya jawab privat');

-- Akun default: admin@example.com / admin123
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@example.com', '$2y$10$yv.RihZMFvzPib5I5C/C.ePHrkkj.BPrZ0hkaX6JsXHI8h1TdBsma', 'admin');
