CREATE DATABASE IF NOT EXISTS db_uap_simlab;
USE db_uap_simlab;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_alat VARCHAR(20) NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT NOT NULL,
    kondisi VARCHAR(30) NOT NULL,
    perlengkapan VARCHAR(150) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    jam_pinjam TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES
('LAB-PRJ-01', 'Proyektor Epson EB-X500', 'Multimedia', 2, 'Baik', 'Kabel Power, Tas/Case', '2026-12-14', '08:30:00'),
('LAB-RTR-02', 'Router MikroTik RB750Gr3', 'Jaringan', 4, 'Baik', 'Kabel Power, Manual Book', '2026-12-14', '09:15:00'),
('LAB-LAN-03', 'LAN Tester dan Kabel Cat6', 'Jaringan', 3, 'Perlu Kalibrasi', 'Tas/Case', '2026-12-13', '13:30:00'),
('LAB-MLT-04', 'Multimeter Digital Sanwa CD800a', 'Alat Ukur', 2, 'Perlu Kalibrasi', 'Tas/Case, Manual Book', '2026-12-12', '10:00:00'),
('LAB-AUD-05', 'Wireless Microphone dan Receiver', 'Audio', 1, 'Baik', 'Kabel Power, Tas/Case, Manual Book', '2026-12-11', '14:00:00');
