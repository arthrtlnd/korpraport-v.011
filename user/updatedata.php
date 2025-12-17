<?php
session_start();
require_once '../app/koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['login']) || !isset($_GET['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$nrp_session = $_SESSION['nrp'];

// 2. Ambil Data Personel (Buku Baru)
$query = "SELECT * FROM personel WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan! <a href='profil.php'>Kembali</a>");
}

// 3. Keamanan: Pastikan hanya pemilik data atau admin yang bisa edit
if ($data['nrp'] !== $nrp_session && $_SESSION['role'] !== 'admin') {
    die("Anda tidak memiliki akses edit data ini! <a href='profil.php'>Kembali</a>");
}

// --- FUNGSI HELPER ---
function clean_val($val) {
    if ($val === null) return null;
    return trim($val);
}

function get_post_val($key) {
    if (!isset($_POST[$key]) || $_POST[$key] === '') {
        return null;
    }
    return trim($_POST[$key]);
}

if (isset($_POST['update'])) {
    // 4. Tangkap Input
    $nama           = clean_val($_POST['nama']);
    $tempat_lahir   = clean_val($_POST['tempat_lahir']);
    $tanggal_lahir  = get_post_val('tanggal_lahir');
    
    $korp           = get_post_val('korp');
    $pangkat        = get_post_val('pangkat');
    $matra          = get_post_val('matra');
    $kd_satker      = get_post_val('satker');
    $kd_gender      = get_post_val('kd_gender');
    
    $alamat         = clean_val($_POST['alamat']);
    $nik            = clean_val($_POST['nik']);
    $no_hp          = clean_val($_POST['no_hp']);
    
    // Data Riwayat
    $satker_lama    = clean_val($_POST['satker_lama']);
    $no_kep_lama    = clean_val($_POST['no_kep_lama']);
    $tmt_kep_lama   = get_post_val('tmt_kep_lama');
    $no_sprint_lama = clean_val($_POST['no_sprint_lama']);
    $tmt_sprint_lama= get_post_val('tmt_sprint_lama');
    
    // Data Baru
    $no_kep_baru    = clean_val($_POST['no_kep_baru']);
    $tmt_kep_baru   = get_post_val('tmt_kep_baru');
    $no_sprint_baru = clean_val($_POST['no_sprint_baru']);
    $tmt_sprint_baru= get_post_val('tmt_sprint_baru');

    // 5. Handle Upload Foto
    $foto_lama = $data['foto_profil'];
    $foto_baru = $foto_lama;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
        $valid_ext = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $valid_ext)) {
            if ($_FILES['foto']['size'] <= 2000000) { // 2MB
                if ($foto_lama != 'default.jpg' && !empty($foto_lama) && file_exists("../uploads/profile/" . $foto_lama)) {
                    unlink("../uploads/profile/" . $foto_lama);
                }
                $nama_file_baru = $data['nrp'] . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/profile/' . $nama_file_baru)) {
                    $foto_baru = $nama_file_baru;
                }
            } else {
                echo "<script>alert('Gagal: Ukuran foto max 2MB');</script>";
            }
        } else {
            echo "<script>alert('Gagal: Format foto harus JPG/PNG');</script>";
        }
    }

    // 6. UPDATE PERSONEL (BUKU BARU)
    $query_update = "UPDATE personel SET 
        nama=?, tempat_lahir=?, tanggal_lahir=?, korp=?, pangkat=?, matra=?, kd_satker=?, alamat=?, nik=?, no_hp=?, kd_gender=?, 
        satker_lama=?, no_kep_lama=?, tmt_kep_lama=?, no_sprint_lama=?, tmt_sprint_lama=?,
        no_kep=?, tmt_kep=?, no_sprint=?, tmt_sprint=?, foto_profil=?
        WHERE id=?";
    
    $stmt_update = mysqli_prepare($conn, $query_update);
    mysqli_stmt_bind_param($stmt_update, "sssssssssssssssssssssi", 
        $nama, $tempat_lahir, $tanggal_lahir, $korp, $pangkat, $matra, $kd_satker, $alamat, $nik, $no_hp, $kd_gender, 
        $satker_lama, $no_kep_lama, $tmt_kep_lama, $no_sprint_lama, $tmt_sprint_lama,
        $no_kep_baru, $tmt_kep_baru, $no_sprint_baru, $tmt_sprint_baru, $foto_baru, $id
    );

    if (mysqli_stmt_execute($stmt_update)) {
        
        // 7. SINKRONISASI KE MASTER (BUKU INDUK)
        $nrp_key = trim($data['nrp']); 
        $msg_master = "";

        // Strategi: Cek dulu apakah NRP ada di master (dengan TRIM agar spasi tidak mengganggu)
        // Kita gunakan query biasa dulu untuk cek existence
        $check_master = mysqli_query($conn, "SELECT id FROM master_personel WHERE TRIM(nrp) = '$nrp_key'");
        $master_exists = (mysqli_num_rows($check_master) > 0);

        if ($master_exists) {
            // --- UPDATE (Jika Data Ada) ---
            $query_sync = "UPDATE master_personel SET 
                nama=?, tempat_lahir=?, tanggal_lahir=?, korp=?, pangkat=?, matra=?, kd_satker=?, alamat=?, nik=?, no_hp=?, kd_gender=?, 
                satker_lama=?, no_kep_lama=?, tmt_kep_lama=?, no_sprint_lama=?, tmt_sprint_lama=?,
                no_kep=?, tmt_kep=?, no_sprint=?, tmt_sprint=?
                WHERE TRIM(nrp)=?"; // Perhatikan TRIM(nrp)
            
            $stmt_sync = mysqli_prepare($conn, $query_sync);
            mysqli_stmt_bind_param($stmt_sync, "sssssssssssssssssssss", 
                $nama, $tempat_lahir, $tanggal_lahir, $korp, $pangkat, $matra, $kd_satker, $alamat, $nik, $no_hp, $kd_gender, 
                $satker_lama, $no_kep_lama, $tmt_kep_lama, $no_sprint_lama, $tmt_sprint_lama,
                $no_kep_baru, $tmt_kep_baru, $no_sprint_baru, $tmt_sprint_baru, $nrp_key
            );
            
            if (mysqli_stmt_execute($stmt_sync)) {
                if (mysqli_stmt_affected_rows($stmt_sync) > 0) {
                    $msg_master = "Master: Updated.";
                } else {
                    $msg_master = "Master: Data Sama (No Change).";
                }
            } else {
                $msg_master = "Master: Error Update (" . mysqli_stmt_error($stmt_sync) . ")";
            }
        } else {
            // --- INSERT (Jika Data Hilang/Typo NRP di Master) ---
            $query_insert = "INSERT INTO master_personel 
                (nrp, nama, tempat_lahir, tanggal_lahir, korp, pangkat, matra, kd_satker, alamat, nik, no_hp, kd_gender, 
                satker_lama, no_kep_lama, tmt_kep_lama, no_sprint_lama, tmt_sprint_lama,
                no_kep, tmt_kep, no_sprint, tmt_sprint)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt_ins = mysqli_prepare($conn, $query_insert);
            mysqli_stmt_bind_param($stmt_ins, "sssssssssssssssssssss", 
                $nrp_key, $nama, $tempat_lahir, $tanggal_lahir, $korp, $pangkat, $matra, $kd_satker, $alamat, $nik, $no_hp, $kd_gender, 
                $satker_lama, $no_kep_lama, $tmt_kep_lama, $no_sprint_lama, $tmt_sprint_lama,
                $no_kep_baru, $tmt_kep_baru, $no_sprint_baru, $tmt_sprint_baru
            );
            
            if (mysqli_stmt_execute($stmt_ins)) {
                $msg_master = "Master: Data Baru Dibuat (Sync Fix).";
            } else {
                $msg_master = "Master: Error Insert (" . mysqli_stmt_error($stmt_ins) . ")";
            }
        }

        // Logging
        catat_log($_SESSION['user_id'], 'UPDATE PROFIL', "User update data. ($msg_master)");
        
        echo "<script>
                alert('Data Profil: BERHASIL UPDATE!\\nSync Status: $msg_master');
                window.location.href='profil.php';
              </script>";
    } else {
        echo "<script>alert('Gagal update Personel: " . mysqli_stmt_error($stmt_update) . "');</script>";
    }
}

// Helper Clean Input
if (!function_exists('clean_input')) {
    function clean_input($data) {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data ?? '')));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - KORPRAPORT</title>
    <link rel="stylesheet" href="../assets/css/update.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Edit Data Personel</h2>
            <form method="POST" enctype="multipart/form-data">
                
                <!-- Foto Profil -->
                <div class="form-group">
                    <label>Foto Profil</label>
                    <?php if (!empty($data['foto_profil']) && $data['foto_profil'] != '-'): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../uploads/profile/<?php echo $data['foto_profil']; ?>" alt="Foto" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*">
                </div>

                <div class="form-grid">
                    <!-- Data Diri -->
                    <div class="form-section">
                        <h3>Data Pribadi</h3>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>NRP</label>
                            <input type="text" value="<?php echo htmlspecialchars($data['nrp']); ?>" disabled style="background: #eee;">
                        </div>
                        <div class="form-group">
                            <label>NIK</label>
                            <input type="text" name="nik" value="<?php echo htmlspecialchars($data['nik'] ?? ''); ?>" maxlength="16">
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="kd_gender">
                                <option value="">- Pilih -</option>
                                <?php 
                                $q_g = mysqli_query($conn, "SELECT * FROM gender");
                                while($g = mysqli_fetch_assoc($q_g)) {
                                    $sel = ($g['kd_gender'] == $data['kd_gender']) ? 'selected' : '';
                                    echo "<option value='".$g['kd_gender']."' $sel>".$g['gender']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" rows="3"><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Data Kedinasan -->
                    <div class="form-section">
                        <h3>Data Kedinasan</h3>
                        <div class="form-group">
                            <label>Matra</label>
                            <select name="matra">
                                <option value="">- Pilih -</option>
                                <?php 
                                $q_m = mysqli_query($conn, "SELECT * FROM matra");
                                while($m = mysqli_fetch_assoc($q_m)) {
                                    $sel = ($m['MTR'] == $data['matra']) ? 'selected' : '';
                                    echo "<option value='".$m['MTR']."' $sel>".$m['Nama']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Korp</label>
                            <select name="korp">
                                <option value="">- Pilih -</option>
                                <?php 
                                $q_k = mysqli_query($conn, "SELECT * FROM korp");
                                while($k = mysqli_fetch_assoc($q_k)) {
                                    $sel = ($k['KORPSID'] == $data['korp']) ? 'selected' : '';
                                    echo "<option value='".$k['KORPSID']."' $sel>".$k['SEBUTAN']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pangkat</label>
                            <select name="pangkat">
                                <option value="">- Pilih -</option>
                                <?php 
                                $q_p = mysqli_query($conn, "SELECT * FROM pangkat");
                                while($p = mysqli_fetch_assoc($q_p)) {
                                    $sel = ($p['kd_pkt'] == $data['pangkat']) ? 'selected' : '';
                                    echo "<option value='".$p['kd_pkt']."' $sel>".$p['sebutan']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Kesatuan / Satker Saat Ini</label>
                            <select name="satker">
                                <option value="">- Pilih -</option>
                                <?php 
                                $q_s = mysqli_query($conn, "SELECT * FROM satker");
                                while($s = mysqli_fetch_assoc($q_s)) {
                                    $sel = ($s['kd_satker'] == $data['kd_satker']) ? 'selected' : '';
                                    echo "<option value='".$s['kd_satker']."' $sel>".$s['nama_satker']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">

                <!-- DETAIL RIWAYAT SATUAN & KEP -->
                <div class="form-grid">
                     <div class="form-section">
                        <h3>Riwayat Lama</h3>
                        <div class="form-group">
                            <label>Satuan Lama (Teks)</label>
                            <input type="text" name="satker_lama" value="<?php echo htmlspecialchars($data['satker_lama'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>No. SKEP Lama</label>
                            <input type="text" name="no_kep_lama" value="<?php echo htmlspecialchars($data['no_kep_lama'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>TMT SKEP Lama</label>
                            <input type="date" name="tmt_kep_lama" value="<?php echo $data['tmt_kep_lama']; ?>">
                        </div>
                        <div class="form-group">
                            <label>No. Sprint Lama</label>
                            <input type="text" name="no_sprint_lama" value="<?php echo htmlspecialchars($data['no_sprint_lama'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>TMT Sprint Lama</label>
                            <input type="date" name="tmt_sprint_lama" value="<?php echo $data['tmt_sprint_lama']; ?>">
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Dasar Jabatan Baru</h3>
                        <div class="form-group">
                            <label>No. SKEP Baru</label>
                            <input type="text" name="no_kep_baru" value="<?php echo htmlspecialchars($data['no_kep'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>TMT SKEP Baru</label>
                            <input type="date" name="tmt_kep_baru" value="<?php echo $data['tmt_kep']; ?>">
                        </div>
                        <div class="form-group">
                            <label>No. Sprint Baru</label>
                            <input type="text" name="no_sprint_baru" value="<?php echo htmlspecialchars($data['no_sprint'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>TMT Sprint Baru</label>
                            <input type="date" name="tmt_sprint_baru" value="<?php echo $data['tmt_sprint']; ?>">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="profil.php" class="btn-cancel">Batal</a>
                    <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>