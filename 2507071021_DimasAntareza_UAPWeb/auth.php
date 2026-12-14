<?php
require_once 'koneksi.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$sukses = '';
$tab = 'login';
$login_nama = '';
$reg_nama = '';
$reg_email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'register') {
        $tab = 'register';
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $reg_nama = $nama;
        $reg_email = $email;

        if ($nama === '' || $email === '' || $password === '') {
            $error = 'Semua field registrasi wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } else {
            $stmtCek = mysqli_prepare($conn, "SELECT id FROM users WHERE nama = ?");
            if ($stmtCek) {
                mysqli_stmt_bind_param($stmtCek, "s", $nama);
                mysqli_stmt_execute($stmtCek);
                mysqli_stmt_store_result($stmtCek);
                $sudahAda = mysqli_stmt_num_rows($stmtCek) > 0;
                mysqli_stmt_close($stmtCek);

                if ($sudahAda) {
                    $error = 'Nama pengguna sudah terdaftar.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmtSimpan = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                    if ($stmtSimpan) {
                        mysqli_stmt_bind_param($stmtSimpan, "sss", $nama, $email, $hash);
                        if (mysqli_stmt_execute($stmtSimpan)) {
                            $sukses = 'Registrasi berhasil. Silakan login.';
                            $tab = 'login';
                            $login_nama = $nama;
                            $reg_nama = '';
                            $reg_email = '';
                        } else {
                            $error = 'Registrasi gagal. Silakan coba lagi.';
                        }
                        mysqli_stmt_close($stmtSimpan);
                    } else {
                        $error = 'Terjadi kesalahan sistem saat registrasi.';
                    }
                }
            } else {
                $error = 'Terjadi kesalahan sistem saat memeriksa akun.';
            }
        }
    } elseif ($aksi === 'login') {
        $tab = 'login';
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';
        $login_nama = $nama;

        if ($nama === '' || $password === '') {
            $error = 'Nama dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } else {
            $stmtLogin = mysqli_prepare($conn, "SELECT id, nama, email, password FROM users WHERE nama = ?");
            if ($stmtLogin) {
                mysqli_stmt_bind_param($stmtLogin, "s", $nama);
                mysqli_stmt_execute($stmtLogin);
                mysqli_stmt_bind_result($stmtLogin, $userId, $userNama, $userEmail, $userHash);
                $ditemukan = mysqli_stmt_fetch($stmtLogin);
                mysqli_stmt_close($stmtLogin);

                if ($ditemukan && password_verify($password, $userHash)) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['nama'] = $userNama;
                    $_SESSION['email'] = $userEmail;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = 'Nama atau password salah.';
                }
            } else {
                $error = 'Terjadi kesalahan sistem saat login.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="page-shell">
        <header>
            <div class="topbar-row">
                <nav aria-label="Informasi Aplikasi">
                    <ul>
                        <li><a href="auth.php" class="active-nav">Akses Asisten</a></li>
                    </ul>
                </nav>

                <a href="auth.php" class="brand-center">
                    <img src="assets/logo-lab.png" alt="Logo Laboratorium" width="48" height="48" class="brand-logo-img">
                    <span>SIMLAB</span>
                </a>

                <div class="topbar-right">
                    <span class="inventory-pill-btn">
                        <span class="inventory-pill-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <span>Portal Lab</span>
                    </span>
                </div>
            </div>
        </header>

        <main>
            <div class="auth-box">
                <span class="section-kicker">SESSION GUARD</span>
                <h1>Akses Asisten Lab</h1>

                <div class="auth-tabs">
                    <button type="button" class="tab-btn btn-outline <?= $tab === 'login' ? 'aktif' : '' ?>" data-target="panel-login">Login Asisten</button>
                    <button type="button" class="tab-btn btn-outline <?= $tab === 'register' ? 'aktif' : '' ?>" data-target="panel-register">Registrasi Baru</button>
                </div>

                <?php if ($error !== ''): ?>
                    <p class="alert alert-error"><?= e($error) ?></p>
                <?php endif; ?>

                <?php if ($sukses !== ''): ?>
                    <p class="alert alert-sukses"><?= e($sukses) ?></p>
                <?php endif; ?>

                <div id="panel-login" class="panel <?= $tab === 'login' ? 'aktif' : '' ?>">
                    <form method="POST" action="auth.php">
                        <input type="hidden" name="aksi" value="login">
                        <fieldset>
                            <legend>Masuk ke SIM-LAB</legend>
                            <div class="form-group">
                                <label for="login-nama">Nama Asisten</label>
                                <input type="text" id="login-nama" name="nama" value="<?= e($login_nama) ?>" placeholder="Masukkan nama asisten" required>
                            </div>
                            <div class="form-group">
                                <label for="login-password">Password</label>
                                <input type="password" id="login-password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                            </div>
                            <div class="form-footer-row">
                                <button type="submit" class="btn-coral">Masuk ke Dashboard &rarr;</button>
                            </div>
                        </fieldset>
                    </form>
                </div>

                <div id="panel-register" class="panel <?= $tab === 'register' ? 'aktif' : '' ?>">
                    <form method="POST" action="auth.php">
                        <input type="hidden" name="aksi" value="register">
                        <fieldset>
                            <legend>Daftar Akun Asisten Baru</legend>
                            <div class="form-group">
                                <label for="reg-nama">Nama Lengkap / Username</label>
                                <input type="text" id="reg-nama" name="nama" value="<?= e($reg_nama) ?>" placeholder="Contoh: Dimas Antareza" required>
                            </div>
                            <div class="form-group">
                                <label for="reg-email">Email Unila</label>
                                <input type="email" id="reg-email" name="email" value="<?= e($reg_email) ?>" placeholder="nama@students.unila.ac.id" required>
                            </div>
                            <div class="form-group">
                                <label for="reg-password">Password (Min. 6 Karakter)</label>
                                <input type="password" id="reg-password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                            </div>
                            <div class="form-footer-row">
                                <button type="submit" class="btn-coral">Daftar Akun Baru &rarr;</button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </main>

        <footer>
            <span><span class="footer-brand">SIMLAB</span> &bull; Sistem Peminjaman Inventaris Lab</span>
            <span><?= e(NAMA_LAB) ?></span>
        </footer>
    </div>
</body>
</html>
