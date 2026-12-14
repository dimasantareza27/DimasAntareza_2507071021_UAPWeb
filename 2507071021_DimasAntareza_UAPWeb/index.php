<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$cari = trim($_GET['cari'] ?? '');
$f_kategori = $_GET['kategori'] ?? '';
$f_kondisi = $_GET['kondisi'] ?? '';

if (!in_array($f_kategori, $daftar_kategori, true)) {
    $f_kategori = '';
}
if (!in_array($f_kondisi, $daftar_kondisi, true)) {
    $f_kondisi = '';
}

$sql = "SELECT * FROM peminjaman";
$where = [];
$tipe = '';
$param = [];

if ($cari !== '') {
    $where[] = "(kode_alat LIKE ? OR nama_alat LIKE ?)";
    $like = '%' . $cari . '%';
    $tipe .= 'ss';
    $param[] = $like;
    $param[] = $like;
}
if ($f_kategori !== '') {
    $where[] = "kategori = ?";
    $tipe .= 's';
    $param[] = $f_kategori;
}
if ($f_kondisi !== '') {
    $where[] = "kondisi = ?";
    $tipe .= 's';
    $param[] = $f_kondisi;
}
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (count($param) > 0) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$ada_data = false;

$totalPeminjaman = hitungTotalPeminjaman();
$namaUser = trim($_SESSION['nama'] ?? 'Asisten');
$kataNama = preg_split('/\s+/', $namaUser);
$inisialUser = '';
foreach (array_slice($kataNama ?: [], 0, 2) as $kata) {
    if ($kata !== '') {
        $inisialUser .= strtoupper(substr($kata, 0, 1));
    }
}
if ($inisialUser === '') {
    $inisialUser = 'AS';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="page-shell">
        <header>
            <div class="topbar-row">
                <nav aria-label="Navigasi Utama">
                    <ul>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="index.php" class="active-nav">Data Peminjaman</a></li>
                        <li><a href="tambah.php">Tambah</a></li>
                    </ul>
                </nav>

                <a href="dashboard.php" class="brand-center">
                    <img src="assets/logo-lab.png" alt="Logo Laboratorium" width="48" height="48" class="brand-logo-img">
                    <span>SIMLAB</span>
                </a>

                <div class="topbar-right">
                    <a href="index.php" class="icon-ghost-btn" aria-label="Cari Alat Lab" title="Cari Alat Lab">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
                        </svg>
                    </a>

                    <span class="user-avatar-chip" title="<?= e($namaUser) ?>">
                        <span class="user-avatar-inner"><?= e($inisialUser) ?></span>
                        <span><?= e($namaUser) ?></span>
                    </span>

                    <a href="index.php" class="inventory-pill-btn">
                        <span class="inventory-pill-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        </span>
                        <span><?= $totalPeminjaman ?> data</span>
                    </a>

                    <a href="logout.php" class="btn-logout-top" title="Keluar dari SIM-LAB">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </header>

        <main>
            <section class="section-block">
                <div class="section-head">
                    <div>
                        <span class="section-kicker">ARSIP INVENTARIS &bull; DB_UAP_SIMLAB</span>
                        <h1>Daftar Peminjaman Alat Lab</h1>
                    </div>
                    <a href="tambah.php" class="btn-coral">+ Catat Peminjaman</a>
                </div>

                <form method="GET" action="index.php" class="filter-bar">
                    <input type="search" id="cari" name="cari" value="<?= e($cari) ?>" placeholder="Cari kode alat (LAB-PRJ-01) atau nama alat..." aria-label="Cari Kode atau Nama Alat">

                    <select id="kategori" name="kategori" aria-label="Filter Kategori">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= $f_kategori === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="kondisi" name="kondisi" aria-label="Filter Kondisi">
                        <option value="">Semua Kondisi</option>
                        <?php foreach ($daftar_kondisi as $knd): ?>
                            <option value="<?= e($knd) ?>" <?= $f_kondisi === $knd ? 'selected' : '' ?>><?= e($knd) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn-coral">Cari</button>
                    <a href="index.php" class="btn-outline">Reset</a>
                </form>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Alat</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Kondisi</th>
                                <th>Perlengkapan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php $ada_data = true; ?>
                                <?php $statusClass = ($row['kondisi'] ?? '') === 'Baik' ? 'status-baik' : 'status-kalibrasi'; ?>
                                <tr>
                                    <td><?= nomorUrut() ?></td>
                                    <td><strong><?= e($row['kode_alat']) ?></strong></td>
                                    <td><?= e($row['nama_alat']) ?></td>
                                    <td><?= e($row['kategori']) ?></td>
                                    <td><?= (int)$row['jumlah'] ?></td>
                                    <td><span class="status-pill <?= $statusClass ?>"><?= e($row['kondisi']) ?></span></td>
                                    <td><?= $row['perlengkapan'] !== '' ? e($row['perlengkapan']) : '-' ?></td>
                                    <td><?= e($row['tanggal_pinjam']) ?></td>
                                    <td><?= e(substr($row['jam_pinjam'], 0, 5)) ?></td>
                                    <td>
                                        <div class="action-row">
                                            <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn-edit">Edit</a>
                                            <a href="hapus.php?id=<?= (int)$row['id'] ?>" class="btn-hapus">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (!$ada_data): ?>
                                <tr>
                                    <td colspan="10" class="empty-cell">Data tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php mysqli_stmt_close($stmt); ?>
            </section>
        </main>

        <footer>
            <span><span class="footer-brand">SIMLAB</span> &bull; Sistem Peminjaman Inventaris Lab</span>
            <span>&copy; 2026 <?= e(NAMA_LAB) ?></span>
        </footer>
    </div>
</body>
</html>
