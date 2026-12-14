<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
if ($id < 1) {
    header("Location: index.php");
    exit;
}

$stmtAmbil = mysqli_prepare($conn, "SELECT * FROM peminjaman WHERE id = ?");
if (!$stmtAmbil) {
    header("Location: index.php");
    exit;
}
mysqli_stmt_bind_param($stmtAmbil, "i", $id);
mysqli_stmt_execute($stmtAmbil);
$resAmbil = mysqli_stmt_get_result($stmtAmbil);
$row = mysqli_fetch_assoc($resAmbil);
mysqli_stmt_close($stmtAmbil);

if (!$row) {
    header("Location: index.php");
    exit;
}

$error = '';
$kode_alat = $row['kode_alat'] ?? '';
$nama_alat = $row['nama_alat'] ?? '';
$kategori = $row['kategori'] ?? '';
$jumlah = (string)($row['jumlah'] ?? '1');
$kondisi = $row['kondisi'] ?? '';
$perlengkapan_terpilih = ($row['perlengkapan'] ?? '') !== '' ? explode(", ", $row['perlengkapan']) : [];
$tanggal_pinjam = $row['tanggal_pinjam'] ?? '';
$jam_pinjam = substr($row['jam_pinjam'] ?? '', 0, 5);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $kode_alat = trim($_POST['kode_alat'] ?? '');
    $nama_alat = trim($_POST['nama_alat'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $jumlah = trim($_POST['jumlah'] ?? '');
    $kondisi = $_POST['kondisi'] ?? '';
    $tanggal_pinjam = trim($_POST['tanggal_pinjam'] ?? '');
    $jam_pinjam = trim($_POST['jam_pinjam'] ?? '');

    $perlengkapan_raw = $_POST['perlengkapan'] ?? [];
    $perlengkapan_terpilih = is_array($perlengkapan_raw)
        ? array_values(array_intersect($daftar_perlengkapan, $perlengkapan_raw))
        : [];

    if (
        $kode_alat === '' ||
        $nama_alat === '' ||
        $kategori === '' ||
        $jumlah === '' ||
        $kondisi === '' ||
        $tanggal_pinjam === '' ||
        $jam_pinjam === ''
    ) {
        $error = 'Semua field wajib diisi.';
    } elseif (!in_array($kategori, $daftar_kategori, true)) {
        $error = 'Kategori tidak valid.';
    } elseif (!in_array($kondisi, $daftar_kondisi, true)) {
        $error = 'Kondisi alat tidak valid.';
    } elseif (!ctype_digit($jumlah) || (int)$jumlah < 1) {
        $error = 'Jumlah harus berupa angka minimal 1.';
    } else {
        $jumlah_int = (int)$jumlah;
        $perlengkapan_str = implode(", ", $perlengkapan_terpilih);

        $stmtUpdate = mysqli_prepare(
            $conn,
            "UPDATE peminjaman SET kode_alat = ?, nama_alat = ?, kategori = ?, jumlah = ?, kondisi = ?, perlengkapan = ?, tanggal_pinjam = ?, jam_pinjam = ? WHERE id = ?"
        );
        if ($stmtUpdate) {
            mysqli_stmt_bind_param(
                $stmtUpdate,
                "sssissssi",
                $kode_alat,
                $nama_alat,
                $kategori,
                $jumlah_int,
                $kondisi,
                $perlengkapan_str,
                $tanggal_pinjam,
                $jam_pinjam,
                $id
            );
            if (mysqli_stmt_execute($stmtUpdate)) {
                mysqli_stmt_close($stmtUpdate);
                header("Location: index.php");
                exit;
            }
            mysqli_stmt_close($stmtUpdate);
        }
        $error = 'Gagal memperbarui data peminjaman.';
    }
}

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
    <title>Edit Peminjaman - SIM-LAB</title>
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
                        <span class="section-kicker">MODE PERBARUI DATA</span>
                        <h1>Edit Peminjaman: <?= e($kode_alat) ?></h1>
                    </div>
                    <a href="index.php" class="btn-outline">&larr; Kembali ke Daftar</a>
                </div>

                <?php if ($error !== ''): ?>
                    <p class="alert alert-error"><?= e($error) ?></p>
                <?php endif; ?>

                <form method="POST" action="edit.php">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <fieldset>
                        <legend>Perubahan Perangkat #<?= e($kode_alat) ?></legend>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="kode_alat">Kode Alat</label>
                                <input type="text" id="kode_alat" name="kode_alat" list="daftar-kode" value="<?= e($kode_alat) ?>" required>
                                <datalist id="daftar-kode">
                                    <option value="LAB-PRJ-01"></option>
                                    <option value="LAB-RTR-02"></option>
                                    <option value="LAB-LAN-03"></option>
                                    <option value="LAB-MLT-04"></option>
                                </datalist>
                            </div>

                            <div class="form-group">
                                <label for="nama_alat">Nama Alat</label>
                                <input type="text" id="nama_alat" name="nama_alat" value="<?= e($nama_alat) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="kategori">Kategori Perangkat</label>
                                <select id="kategori" name="kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($daftar_kategori as $kat): ?>
                                        <option value="<?= e($kat) ?>" <?= $kategori === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="jumlah">Jumlah Unit</label>
                                <input type="number" id="jumlah" name="jumlah" min="1" value="<?= e($jumlah) ?>" required>
                            </div>

                            <div class="form-group">
                                <span class="field-label">Kondisi Alat</span>
                                <div class="choice-row">
                                    <?php foreach ($daftar_kondisi as $idx => $knd): ?>
                                        <label class="choice-label" for="kondisi-<?= $idx ?>">
                                            <input type="radio" id="kondisi-<?= $idx ?>" name="kondisi" value="<?= e($knd) ?>" <?= $kondisi === $knd ? 'checked' : '' ?> required>
                                            <?= e($knd) ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <span class="field-label">Perlengkapan Tambahan</span>
                                <div class="choice-row">
                                    <?php foreach ($daftar_perlengkapan as $idx => $prl): ?>
                                        <label class="choice-label" for="perlengkapan-<?= $idx ?>">
                                            <input type="checkbox" id="perlengkapan-<?= $idx ?>" name="perlengkapan[]" value="<?= e($prl) ?>" <?= in_array($prl, $perlengkapan_terpilih, true) ? 'checked' : '' ?>>
                                            <?= e($prl) ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= e($tanggal_pinjam) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="jam_pinjam">Jam Pinjam</label>
                                <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= e($jam_pinjam) ?>" required>
                            </div>
                        </div>

                        <input type="hidden" name="petugas" value="<?= e($namaUser) ?>">

                        <div class="form-footer-row">
                            <a href="index.php" class="btn-outline">Batal</a>
                            <button type="submit" class="btn-coral">Simpan Perubahan</button>
                        </div>
                    </fieldset>
                </form>
            </section>
        </main>

        <footer>
            <span><span class="footer-brand">SIMLAB</span> &bull; Sistem Peminjaman Inventaris Lab</span>
            <span>&copy; 2026 <?= e(NAMA_LAB) ?></span>
        </footer>
    </div>
</body>
</html>
