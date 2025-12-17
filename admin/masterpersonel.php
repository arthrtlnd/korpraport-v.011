<?php
session_start();
require_once '../app/koneksi.php';

if (function_exists('check_admin')) {
    check_admin();
} else {
    if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../auth/login.php");
        exit();
    }
}

$success = '';
$error = '';
if (isset($_SESSION['success'])) { $success = $_SESSION['success']; unset($_SESSION['success']); }
if (isset($_SESSION['error'])) { $error = $_SESSION['error']; unset($_SESSION['error']); }

// --- FILTER & PAGINATION ---
$where_clause = "WHERE 1=1";
$join_clause = "";
$search = '';
$date_from = '';
$date_to = '';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;

// Helper
if (!function_exists('clean_input')) {
    function clean_input($data) { global $conn; return mysqli_real_escape_string($conn, htmlspecialchars(trim($data))); }
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $where_clause .= " AND (p.nrp LIKE '%$search%' OR p.nama LIKE '%$search%' OR pkt.sebutan LIKE '%$search%')";
}

if (!empty($_GET['date_from']) && !empty($_GET['date_to'])) {
    $date_from = clean_input($_GET['date_from']);
    $date_to = clean_input($_GET['date_to']);
    $join_clause = " INNER JOIN ( SELECT u.nrp, MAX(h.waktu) as login_time FROM history_log h JOIN users u ON h.user_id = u.id WHERE h.aksi = 'LOGIN' GROUP BY u.nrp ) AS h_log ON p.nrp = h_log.nrp ";
    $where_clause .= " AND h_log.login_time BETWEEN '$date_from 00:00:00' AND '$date_to 23:59:59'";
}

// --- PENTING: PARAMETER UNTUK LINK EXPORT ---
// Parameter 'export' => '1' WAJIB ada agar export_excel.php bekerja
$filter_params = http_build_query([
    'export' => '1',
    'search' => $search,
    'date_from' => $date_from,
    'date_to' => $date_to
]);

// QUERY: Mengambil data dari PERSONEL (User Aktif)
$query_total = "SELECT COUNT(DISTINCT p.id) as total FROM personel p LEFT JOIN users u ON p.nrp = u.nrp LEFT JOIN pangkat pkt ON p.pangkat = pkt.kd_pkt $join_clause $where_clause";
$result_total = mysqli_query($conn, $query_total);
$total_personel_found = mysqli_fetch_assoc($result_total)['total'];

$query = "SELECT p.*, u.role, g.gender, k.SEBUTAN as korp_sebutan, pkt.sebutan as pangkat_sebutan, m.Nama as matra_nama, s.nama_satker, s_lama.nama_satker as nama_satker_lama
          FROM personel p 
          LEFT JOIN users u ON p.nrp = u.nrp 
          LEFT JOIN gender g ON p.kd_gender = g.kd_gender 
          LEFT JOIN korp k ON p.korp = k.KORPSID 
          LEFT JOIN pangkat pkt ON p.pangkat = pkt.kd_pkt 
          LEFT JOIN matra m ON p.matra = m.MTR 
          LEFT JOIN satker s ON p.kd_satker = s.kd_satker 
          LEFT JOIN satker s_lama ON p.satker_lama = s_lama.kd_satker 
          $join_clause $where_clause 
          GROUP BY p.id ORDER BY p.id DESC LIMIT $limit";
$result = mysqli_query($conn, $query);
$total_personel_showing = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Personel - KORPRAPORT</title>
    <link rel="stylesheet" href="../assets/css/masterpersonel.css">
    <style>
        .btn-download { background: #28a745; color: white; padding: 6px 12px; font-size: 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; transition: all 0.3s; display: inline-block; margin-top: 4px; }
        .btn-download:hover { background: #218838; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
        th, td { white-space: nowrap; }
        .badge-admin { background: #2c3e50; color: white; padding: 3px 8px; border-radius: 4px; font-size: 11px; }
        .badge-user { background: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>KORPRAPORT</h2>
            <p>Admin Panel</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><span>📊</span> Dashboard</a></li>
            <li><a href="masterpersonel.php" class="active"><span>👥</span> Master Data Personel</a></li>
            <li><a href="adduser.php"><span>➕</span> Tambah User</a></li>
            <li><a href="historylog.php"><span>📋</span> History Log</a></li>
            <li><a href="../auth/logout.php"><span>🚪</span> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Data Personel Aktif</h1>
            <div class="user-info">
                <span>Menampilkan <strong><?php echo $total_personel_showing; ?></strong> dari <strong><?php echo $total_personel_found; ?></strong> data ditemukan</span>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <div class="header-actions">
                    <button class="btn btn-success" onclick="document.getElementById('importModal').style.display='block'">
                        📥 Import Excel
                    </button>
                    
                    <!-- TOMBOL EXPORT: Menggunakan href dengan parameter export=1 -->
                    <a href="export_excel.php?<?php echo $filter_params; ?>" class="btn btn-primary">📤 Export (Excel)</a>
                    
                    <a href="adduser.php" class="btn btn-secondary">➕ Tambah User</a>
                </div>
            </div>
            
            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <div class="filter-group">
                        <label>Cari (NRP, Nama, Pangkat)</label>
                        <input type="text" name="search" placeholder="Cari..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-group">
                        <label>Login Dari Tanggal:</label>
                        <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="filter-group">
                        <label>Login Sampai Tanggal:</label>
                        <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="filter-group">
                        <label>Tampilkan:</label>
                        <select name="limit" onchange="this.form.submit()">
                            <option value="5" <?php echo $limit == 5 ? 'selected' : ''; ?>>5</option>
                            <option value="25" <?php echo $limit == 25 ? 'selected' : ''; ?>>25</option>
                            <option value="50" <?php echo $limit == 50 ? 'selected' : ''; ?>>50</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-search">🔍 Filter</button>
                    <a href="masterpersonel.php" class="btn btn-reset">🔄 Reset</a>
                </form>
            </div>
            
            <div class="table-container">
                <table id="personelTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NRP</th>
                            <th>Pangkat</th>
                            <th>Korp</th>
                            <th>Matra</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            
                            <th>Satuan Lama</th>
                            <th>No KEP Lama</th>
                            <th>TMT KEP Lama</th>
                            <th>No Sprint Lama</th>
                            <th>TMT Sprint Lama</th>
                            <th>Satuan Baru</th>
                            <th>No KEP Baru</th>
                            <th>TMT KEP Baru</th>
                            <th>No Sprint Baru</th>
                            <th>TMT Sprint Baru</th>
                            
                            <th>NIK</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['nrp']); ?></td>
                            <td><?php echo htmlspecialchars($row['pangkat_sebutan'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['korp_sebutan'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['matra_nama'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['gender'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['tempat_lahir'] ?? '-'); ?></td>
                            <td><?php echo $row['tanggal_lahir'] ? date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-'; ?></td>
                            
                            <td><?php echo htmlspecialchars($row['satker_lama'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['no_kep_lama'] ?? '-'); ?></td>
                            <td><?php echo $row['tmt_kep_lama'] ? date('d/m/Y', strtotime($row['tmt_kep_lama'])) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($row['no_sprint_lama'] ?? '-'); ?></td>
                            <td><?php echo $row['tmt_sprint_lama'] ? date('d/m/Y', strtotime($row['tmt_sprint_lama'])) : '-'; ?></td>
                            
                            <td><?php echo htmlspecialchars($row['nama_satker'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['no_kep'] ?? '-'); ?></td>
                            <td><?php echo $row['tmt_kep'] ? date('d/m/Y', strtotime($row['tmt_kep'])) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($row['no_sprint'] ?? '-'); ?></td>
                            <td><?php echo $row['tmt_sprint'] ? date('d/m/Y', strtotime($row['tmt_sprint'])) : '-'; ?></td>

                            <td><?php echo htmlspecialchars($row['nik'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($row['role'] ?? 'user'); ?>">
                                    <?php echo strtoupper($row['role'] ?? 'USER'); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edituser.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="deleteuser.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    <?php if (!empty($row['foto_profil'])): ?>
                                        <a href="../uploads/profile/<?php echo $row['foto_profil']; ?>" class="btn-download" download="FOTO_<?php echo $row['nrp']; ?>">Unduh Foto</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if ($total_personel_showing == 0): ?>
                        <tr>
                            <td colspan="24" style="text-align: center; padding: 30px; color: #999;">Tidak ada data yang ditemukan. (User belum login/aktif)</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Import Modal -->
    <div id="importModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('importModal').style.display='none'">&times;</span>
            <h2>Import Data dari Excel</h2>
            <p>Pastikan format kolom sesuai dengan template terbaru (V3).</p>
            <form action="export_excel.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Pilih File Excel (.xlsx atau .xls)</label>
                    <input type="file" name="file" accept=".xlsx,.xls" required>
                </div>
                <button type="submit" name="import" class="btn btn-primary">Upload & Import</button>
            </form>
            <div style="margin-top: 15px;">
                <a href="download_template.php" class="btn btn-secondary">📥 Download Template V3</a>
            </div>
        </div>
    </div>
    
    <script>
        window.onclick = function(event) {
            const modal = document.getElementById('importModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>