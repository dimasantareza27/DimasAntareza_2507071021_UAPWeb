<?php
$conn = mysqli_connect("localhost", "root", "root", "db_uap_simlab");
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

define('NAMA_LAB', 'Laboratorium Komputer Ilmu Komputer Unila');

$daftar_kategori = ['Jaringan', 'Multimedia', 'Perangkat Komputer', 'Alat Ukur', 'Audio'];
$daftar_kondisi = ['Baik', 'Perlu Kalibrasi'];
$daftar_perlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];

/**
 * Menghitung total peminjaman (opsional filter kondisi).
 */
function hitungTotalPeminjaman($kondisi = '')
{
    global $conn;
    $total = 0;

    if ($kondisi === '') {
        $hasil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman");
        if ($hasil) {
            $row = mysqli_fetch_assoc($hasil);
            $total = (int)($row['total'] ?? 0);
            mysqli_free_result($hasil);
        }
        return $total;
    }

    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE kondisi = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $kondisi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $jumlah);
        if (mysqli_stmt_fetch($stmt)) {
            $total = (int)$jumlah;
        }
        mysqli_stmt_close($stmt);
    }

    return $total;
}

/**
 * Mengembalikan jumlah kategori perangkat yang terdaftar.
 */
function jumlahKategori()
{
    global $daftar_kategori;
    return count($daftar_kategori);
}

/**
 * Menghasilkan nomor urut tabel menggunakan static variable.
 */
function nomorUrut()
{
    static $no = 0;
    $no++;
    return $no;
}

/**
 * Mengamankan output HTML terhadap XSS.
 */
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
