<?php
session_start();
require_once '../app/koneksi.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/profil.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Bersihkan input NRP (huruf & angka)
    $nrp = clean_input($_POST['nrp']);
    $password = $_POST['password'];
    
    // Validasi input kosong
    if (empty($nrp) || empty($password)) {
        $error = "NRP dan Password harus diisi!";
    } else {
        // --- CEK 1: APAKAH USER SUDAH TERDAFTAR DI TABEL USERS? ---
        $query = "SELECT * FROM users WHERE nrp = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $nrp);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        // KASUS A: User Sudah Punya Akun (Sudah Pernah Login)
        if ($row = mysqli_fetch_assoc($result)) {
            // Verifikasi password database
            if (password_verify($password, $row['password'])) {
                // Login Sukses
                buat_session($row);
                catat_log($row['id'], 'LOGIN', 'User ' . $nrp . ' berhasil login');
                
                // Redirect
                if ($row['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../user/profil.php");
                }
                exit();
            } else {
                $error = "Password salah!";
            }
        } 
        // KASUS B: User Belum Punya Akun (Cek di BUKU LAMA / Master Personel)
        else {
            $query_master = "SELECT * FROM master_personel WHERE nrp = ?";
            $stmt_m = mysqli_prepare($conn, $query_master);
            mysqli_stmt_bind_param($stmt_m, "s", $nrp);
            mysqli_stmt_execute($stmt_m);
            $result_m = mysqli_stmt_get_result($stmt_m);
            
            if ($row_m = mysqli_fetch_assoc($result_m)) {
                // User ditemukan di Buku Lama!
                // Cek apakah user memasukkan password default "password"
                if ($password === 'password') {
                    // --- PROSES AUTO-REGISTER & AKTIVASI ---
                    
                    // 1. Buat Akun di tabel users
                    $pass_hash = password_hash($password, PASSWORD_DEFAULT); // Hash 'password'
                    $insert_user = "INSERT INTO users (nrp, password, role) VALUES (?, ?, 'user')";
                    $stmt_iu = mysqli_prepare($conn, $insert_user);
                    mysqli_stmt_bind_param($stmt_iu, "ss", $nrp, $pass_hash);
                    
                    if (mysqli_stmt_execute($stmt_iu)) {
                        $new_user_id = mysqli_insert_id($conn);
                        
                        // 2. Salin Data dari Master Personel (Buku Lama) ke Personel (Buku Baru)
                        // Kita tidak menyalin kolom 'id' agar auto-increment personel berjalan sendiri
                        $copy_query = "INSERT INTO personel (nrp, nama, tempat_lahir, tanggal_lahir, korp, pangkat, matra, kd_satker, alamat, nik, no_hp, no_kep, no_sprint, kd_gender, satker_lama, no_kep_lama, no_sprint_lama, foto_profil, tmt_kep, tmt_sprint, tmt_kep_lama, tmt_sprint_lama)
                                       SELECT nrp, nama, tempat_lahir, tanggal_lahir, korp, pangkat, matra, kd_satker, alamat, nik, no_hp, no_kep, no_sprint, kd_gender, satker_lama, no_kep_lama, no_sprint_lama, foto_profil, tmt_kep, tmt_sprint, tmt_kep_lama, tmt_sprint_lama
                                       FROM master_personel WHERE nrp = ?";
                        $stmt_copy = mysqli_prepare($conn, $copy_query);
                        mysqli_stmt_bind_param($stmt_copy, "s", $nrp);
                        mysqli_stmt_execute($stmt_copy);
                        
                        // 3. Login User Baru
                        $_SESSION['login'] = true;
                        $_SESSION['user_id'] = $new_user_id;
                        $_SESSION['nrp'] = $nrp;
                        $_SESSION['role'] = 'user';
                        
                        catat_log($new_user_id, 'LOGIN', 'Aktivasi user baru dari Master Data');
                        
                        // Redirect ke profil dengan pesan selamat datang
                        header("Location: ../user/profil.php?first_login=1&msg=activated");
                        exit();
                    } else {
                        $error = "Gagal membuat akun. Silakan hubungi admin.";
                    }
                } else {
                    $error = "Ini login pertama Anda. Gunakan password default: 'password'";
                }
            } else {
                $error = "NRP tidak ditemukan di sistem.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}

function buat_session($row) {
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['nrp'] = $row['nrp'];
    $_SESSION['role'] = $row['role'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KORPRAPORT</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <header>
        <div class="header">
        <img src="../assets/img/logo-2.png" alt="logo">
        <div class="header-title">
            <h2>SISTEM INFORMASI PERSONEL</h2>
            <h2>MARKAS BESAR TENTARA NASIONAL INDONESIA</h2>
        </div>
    </header>
    <div class="container">
        <div class="left-section">
            <div class="logo-section">
                <div class="main-logo"><img src="../assets/img/logo.png" alt="main-logo"></div>
                <div class="divider"></div>
                <div class="brand-text">PUSINFO<br>LAHTA</div>
            </div>
        </div>
        <div class="right-section">
            <div class="decorative-wave"></div>
            <div class="login-card">
                <div class="login-title">Masuk ke dalam</div>
                <div class="login-subtitle">Akun Anda</div>

                <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label class="form-label">NRP / NIP</label>
                        <div class="input-wrapper">
                            <input type="text" name="nrp" class="form-input" required placeholder="Masukkan NRP/NIP">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kata sandi</label>
                        <div class="input-wrapper">
                            <input type="password" name="password" class="form-input" required placeholder="Masukkan Kata Sandi">
                        </div>
                    </div>
                    <button type="submit" name="login" class="login-button">Masuk</button>
                    <!-- <ul style="margin-top: 10px;">
                        <li><a href="#" style="font-size: 0.8rem; color: #666;">Password default: password</a></li>
                    </ul> -->
                </form>

            </div>
        </div>
    </div>
</body>
</html>