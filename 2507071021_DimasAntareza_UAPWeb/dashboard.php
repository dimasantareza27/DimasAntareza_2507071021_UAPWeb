<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$totalPeminjaman = hitungTotalPeminjaman();
$kondisiBaik = hitungTotalPeminjaman('Baik');
$perluKalibrasi = hitungTotalPeminjaman('Perlu Kalibrasi');
$totalKategori = jumlahKategori();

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
    <title>Dashboard - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="page-shell">
        <header>
            <div class="topbar-row">
                <nav aria-label="Navigasi Utama">
                    <ul>
                        <li><a href="dashboard.php" class="active-nav">Dashboard</a></li>
                        <li><a href="index.php">Data Peminjaman</a></li>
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
            <section class="hero-wrapper" aria-label="Sorotan SIM-LAB">
                <div class="hero-headline-row">
                    <div class="hero-phrase">
                        <span class="hero-italic-lead">Kelola</span>
                        <span class="hero-chunky-word">ALAT</span>
                    </div>
                    <div class="hero-phrase">
                        <span class="hero-italic-lead">Pantau</span>
                        <span class="hero-chunky-word">LAB</span>
                    </div>
                </div>

                <div class="coral-hero-card">
                    <div class="coral-wave-bg" aria-hidden="true">
                        <svg viewBox="0 0 1100 420" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M-40 300 C 120 120, 260 390, 440 210 C 600 50, 740 360, 960 150 C 1040 80, 1110 120, 1140 160" stroke="rgba(255,255,255,0.12)" stroke-width="58" stroke-linecap="round" fill="none" />
                            <path d="M180 430 C 310 260, 470 390, 620 220 C 760 60, 910 310, 1120 190" stroke="rgba(255,255,255,0.08)" stroke-width="44" stroke-linecap="round" fill="none" />
                        </svg>
                    </div>

                    <div class="hero-col-left">
                        <div>
                            <span class="hero-kicker"><?= e(NAMA_LAB) ?></span>
                            <h1 class="hero-card-title">Sistem Lab yang Cepat &amp; Rapi</h1>
                            <p class="hero-card-desc">
                                Pencatatan peminjaman proyektor, router, kabel LAN, hingga alat ukur praktikum Ilmu Komputer Unila.
                            </p>
                            <a href="tambah.php" class="btn-split-pill">
                                <span class="btn-split-label">Catat Baru</span>
                                <span class="btn-split-arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <div class="hero-col-center">
                        <svg class="hero-popout-art" viewBox="0 0 320 390" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Perangkat Praktikum Lab">
                            <path d="M98 92 C98 42, 222 42, 222 92 L226 116 L94 116 Z" fill="#0D5C46" stroke="#1E1E1E" stroke-width="3.5" />
                            <path d="M114 56 L110 116 M134 49 L132 116 M156 47 L156 116 M178 49 L180 116 M200 56 L204 116" stroke="#1E1E1E" stroke-width="2.5" opacity="0.55" />
                            <rect x="86" y="102" width="148" height="24" rx="12" fill="#0B4736" stroke="#1E1E1E" stroke-width="3.5" />
                            <rect x="92" y="122" width="136" height="86" rx="28" fill="#FAF6F2" stroke="#1E1E1E" stroke-width="3.5" />
                            <rect x="108" y="142" width="104" height="44" rx="16" fill="#1E1E1E" />
                            <circle cx="138" cy="164" r="9" fill="#F76363" />
                            <circle cx="182" cy="164" r="9" fill="#68B3D8" />
                            <path d="M150 172 Q160 180 170 172" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" />
                            <path d="M56 244 C56 206, 98 196, 160 196 C222 196, 264 206, 264 244 L286 382 L34 382 Z" fill="#F6F4F0" stroke="#1E1E1E" stroke-width="3.5" stroke-linejoin="round" />
                            <polygon points="94,234 156,234 128,298 76,298" fill="#1E1E1E" />
                            <polygon points="156,234 228,234 206,282 142,282" fill="#F76363" />
                            <polygon points="122,282 214,282 184,344 98,344" fill="#0E7C5D" />
                            <polygon points="166,282 246,320 226,374 148,344" fill="#1E1E1E" />
                            <polygon points="88,306 146,344 124,378 68,354" fill="#F76363" />
                            <rect x="132" y="246" width="44" height="10" rx="5" fill="#FFFFFF" />
                            <rect x="150" y="302" width="36" height="8" rx="4" fill="#FFFFFF" />
                            <path d="M140 202 L134 252" stroke="#1E1E1E" stroke-width="4" stroke-linecap="round" />
                            <path d="M180 202 L186 252" stroke="#1E1E1E" stroke-width="4" stroke-linecap="round" />
                            <circle cx="134" cy="256" r="5" fill="#F76363" stroke="#1E1E1E" stroke-width="2" />
                            <circle cx="186" cy="256" r="5" fill="#0E7C5D" stroke="#1E1E1E" stroke-width="2" />
                        </svg>
                    </div>

                    <div class="hero-col-right">
                        <div class="hero-mini-perks">
                            <div class="mini-perk-item">
                                <span class="mini-perk-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                        <circle cx="7" cy="7" r="1.5" fill="currentColor"></circle>
                                    </svg>
                                </span>
                                <span><?= $totalKategori ?> Kategori<br>Inventaris</span>
                            </div>

                            <div class="mini-perk-item">
                                <span class="mini-perk-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <polygon points="12 2 15 9 22 9.5 16.5 14 18.2 21 12 17.3 5.8 21 7.5 14 2 9.5 9 9 12 2"></polygon>
                                    </svg>
                                </span>
                                <span>Status Alat<br>Real-Time</span>
                            </div>

                            <div class="mini-perk-item">
                                <span class="mini-perk-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <circle cx="12" cy="13" r="8"></circle>
                                        <polyline points="12 9 12 13 15 15"></polyline>
                                        <line x1="9" y1="2" x2="15" y2="2"></line>
                                    </svg>
                                </span>
                                <span>Jadwal Piket<br>Teratur</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-block" aria-label="Ringkasan Statistik Lab">
                <div class="section-head">
                    <div>
                        <span class="section-kicker">RINGKASAN REAL-TIME</span>
                        <h2>Statistik Peminjaman Inventaris</h2>
                    </div>
                    <a href="index.php" class="btn-outline">Buka Semua Data &rarr;</a>
                </div>

                <div class="stats-grid">
                    <article class="card">
                        <span class="badge badge-coral">AKTIF</span>
                        <h3>Total Peminjaman</h3>
                        <div class="stat-number"><?= $totalPeminjaman ?></div>
                        <p>Total transaksi peminjaman perangkat praktikum yang tercatat.</p>
                    </article>

                    <article class="card">
                        <span class="badge badge-emerald">SIAP PAKAI</span>
                        <h3>Alat Kondisi Baik</h3>
                        <div class="stat-number"><?= $kondisiBaik ?></div>
                        <p>Perangkat dalam kondisi normal dan siap digunakan mahasiswa.</p>
                    </article>

                    <article class="card">
                        <span class="badge badge-dark">KALIBRASI</span>
                        <h3>Perlu Kalibrasi</h3>
                        <div class="stat-number"><?= $perluKalibrasi ?></div>
                        <p>Perangkat yang dijadwalkan pemeriksaan ulang oleh asisten teknis.</p>
                    </article>
                </div>
            </section>

            <section class="section-block" aria-label="Jadwal Piket Laboratorium">
                <div class="section-head">
                    <div>
                        <span class="section-kicker">JAM OPERASIONAL</span>
                        <h2>Jadwal Piket Asisten Laboratorium</h2>
                    </div>
                    <a href="tambah.php" class="btn-coral">+ Tambah Peminjaman</a>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2">Hari</th>
                                <th colspan="2">Jadwal Operasional</th>
                                <th rowspan="2">Penanggung Jawab</th>
                            </tr>
                            <tr>
                                <th>Sesi Pagi</th>
                                <th>Sesi Siang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Senin - Rabu</strong></td>
                                <td>08:00 - 11:30 WIB</td>
                                <td>13:00 - 16:00 WIB</td>
                                <td>Asisten Divisi Jaringan</td>
                            </tr>
                            <tr>
                                <td><strong>Kamis - Jumat</strong></td>
                                <td>08:00 - 11:00 WIB</td>
                                <td>13:30 - 16:00 WIB</td>
                                <td>Asisten Divisi Pemrograman</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4"><em>Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab</em></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section class="rules-wrapper" aria-label="Tata Tertib dan Kategori Alat">
                <article id="tata-tertib">
                    <span class="section-kicker">ATURAN WAJIB LAB</span>
                    <h2>Tata Tertib Peminjaman</h2>
                    <ol>
                        <li>Asisten wajib memeriksa kondisi fisik dan kelengkapan kabel sebelum alat diserahkan.</li>
                        <li>Peminjam wajib menunjukkan identitas mahasiswa atau asisten yang masih aktif.</li>
                        <li>Setiap peminjaman wajib dicatat pada sistem SIM-LAB sebelum perangkat dibawa keluar lab.</li>
                        <li>Pengembalian alat maksimal pukul 16:00 WIB pada hari peminjaman kecuali ada izin Kepala Lab.</li>
                        <li>Kerusakan atau kehilangan akibat kelalaian menjadi tanggung jawab penuh peminjam.</li>
                    </ol>

                    <h3>Daftar Kategori Alat (<?= $totalKategori ?>)</h3>
                    <ul>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <li><?= e($kat) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>

                <aside class="rules-aside">
                    <span class="section-kicker">TAUTAN CEPAT</span>
                    <h3><?= e(NAMA_LAB) ?></h3>
                    <p>
                        Pastikan setiap pencatatan peminjaman dilengkapi kode alat, kondisi terkini, serta daftar
                        perlengkapan agar inventaris lab selalu terkontrol.
                    </p>
                    <div class="aside-btn-stack">
                        <a href="#tata-tertib" class="btn-coral">Baca Ulang Tata Tertib</a>
                        <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer" class="btn-outline">Portal Resmi Unila &nearr;</a>
                    </div>
                </aside>

                <div class="clear-both"></div>
            </section>
        </main>

        <footer>
            <span><span class="footer-brand">SIMLAB</span> &bull; Sistem Peminjaman Inventaris Lab</span>
            <span>&copy; 2026 <?= e(NAMA_LAB) ?></span>
        </footer>
    </div>
</body>
</html>
