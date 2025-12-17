<?php
session_start();
require_once '../app/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

// 1. Cek Akses Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Helper Clean Input
if (!function_exists('clean_input')) {
    function clean_input($data) {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data ?? '')));
    }
}

// ==========================================
// FITUR EXPORT (DARI TABEL PERSONEL / AKTIF)
// ==========================================
if (isset($_GET['export']) || isset($_POST['export'])) {
    
    // Bersihkan buffer output agar file Excel tidak corrupt
    if (ob_get_length()) ob_end_clean();

    $where_clause = "WHERE 1=1";
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = clean_input($_GET['search']);
        $where_clause .= " AND (p.nrp LIKE '%$search%' OR p.nama LIKE '%$search%')";
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Data Personel Aktif');

    // Header
    $headers = [
        'A' => 'No', 'B' => 'NRP', 'C' => 'Nama Lengkap', 'D' => 'Tempat Lahir', 'E' => 'Tanggal Lahir',
        'F' => 'Korp', 'G' => 'Pangkat', 'H' => 'Matra', 'I' => 'Satker Saat Ini', 'J' => 'Alamat',
        'K' => 'NIK', 'L' => 'No HP', 'M' => 'Gender',
        'N' => 'Satker Lama', 'O' => 'No Kep Lama', 'P' => 'TMT Kep Lama', 'Q' => 'No Sprint Lama', 'R' => 'TMT Sprint Lama',
        'S' => 'No Kep Baru', 'T' => 'TMT Kep Baru', 'U' => 'No Sprint Baru', 'V' => 'TMT Sprint Baru'
    ];

    foreach ($headers as $col => $text) {
        $sheet->setCellValue($col . '1', $text);
        $sheet->getStyle($col . '1')->getFont()->setBold(true);
    }

    // Query Data Personel
    $query = "SELECT p.*, k.SEBUTAN as nama_korp, pkt.sebutan as nama_pangkat, m.Nama as nama_matra, s.nama_satker 
              FROM personel p 
              LEFT JOIN korp k ON p.korp = k.KORPSID 
              LEFT JOIN pangkat pkt ON p.pangkat = pkt.kd_pkt
              LEFT JOIN matra m ON p.matra = m.MTR
              LEFT JOIN satker s ON p.kd_satker = s.kd_satker
              $where_clause
              ORDER BY p.id DESC";
    
    $result = mysqli_query($conn, $query);
    
    $row = 2;
    $no = 1;
    while ($data = mysqli_fetch_assoc($result)) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValueExplicit('B' . $row, $data['nrp'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValue('C' . $row, $data['nama']);
        $sheet->setCellValue('D' . $row, $data['tempat_lahir']);
        $sheet->setCellValue('E' . $row, $data['tanggal_lahir']);
        $sheet->setCellValue('F' . $row, $data['nama_korp']);
        $sheet->setCellValue('G' . $row, $data['nama_pangkat']);
        $sheet->setCellValue('H' . $row, $data['nama_matra']);
        $sheet->setCellValue('I' . $row, $data['nama_satker']);
        $sheet->setCellValue('J' . $row, $data['alamat']);
        $sheet->setCellValueExplicit('K' . $row, $data['nik'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValueExplicit('L' . $row, $data['no_hp'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValue('M' . $row, $data['kd_gender']);
        
        $sheet->setCellValue('N' . $row, $data['satker_lama']);
        $sheet->setCellValue('O' . $row, $data['no_kep_lama']);
        $sheet->setCellValue('P' . $row, $data['tmt_kep_lama']);
        $sheet->setCellValue('Q' . $row, $data['no_sprint_lama']);
        $sheet->setCellValue('R' . $row, $data['tmt_sprint_lama']);
        
        $sheet->setCellValue('S' . $row, $data['no_kep']);
        $sheet->setCellValue('T' . $row, $data['tmt_kep']);
        $sheet->setCellValue('U' . $row, $data['no_sprint']);
        $sheet->setCellValue('V' . $row, $data['tmt_sprint']);
        
        $row++;
    }

    foreach (range('A', 'V') as $columnID) {
        $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }

    if (isset($_SESSION['user_id'])) {
        catat_log($_SESSION['user_id'], 'EXPORT DATA', 'Admin melakukan export data personel');
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Data_Personel_Aktif_' . date('Y-m-d_H-i-s') . '.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
}

// ==========================================
// FITUR IMPORT (KE TABEL MASTER_PERSONEL)
// ==========================================
if (isset($_POST['import'])) {
    
    if (!isset($_FILES['file']['name']) || $_FILES['file']['error'] != 0) {
        $_SESSION['error'] = "File tidak valid atau tidak ada file yang dipilih.";
        header("Location: masterpersonel.php");
        exit();
    }

    $file = $_FILES['file']['tmp_name'];
    $extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

    if (in_array($extension, ['xls', 'xlsx'])) {
        try {
            $spreadsheet = IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $sukses = 0;
            $gagal = 0;

            // --- MAPPING DATA REF ---
            $ref_korp = []; $q_k = mysqli_query($conn, "SELECT KORPSID, SEBUTAN FROM korp"); while($r = mysqli_fetch_assoc($q_k)) $ref_korp[strtoupper(trim($r['SEBUTAN']))] = $r['KORPSID'];
            $ref_pkt = []; $q_p = mysqli_query($conn, "SELECT kd_pkt, sebutan FROM pangkat"); while($r = mysqli_fetch_assoc($q_p)) $ref_pkt[strtoupper(trim($r['sebutan']))] = $r['kd_pkt'];
            $ref_mtr = []; $q_m = mysqli_query($conn, "SELECT MTR, Nama FROM matra"); while($r = mysqli_fetch_assoc($q_m)) $ref_mtr[strtoupper(trim($r['Nama']))] = $r['MTR'];
            $ref_stk = []; $q_s = mysqli_query($conn, "SELECT kd_satker, nama_satker FROM satker"); while($r = mysqli_fetch_assoc($q_s)) $ref_stk[strtoupper(trim($r['nama_satker']))] = $r['kd_satker'];

            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];
                $nrp = clean_input($row[1]);
                $nama = clean_input($row[2]);
                if (empty($nrp) || empty($nama)) continue;

                // Data Parsing
                $tempat_lahir = clean_input($row[3]);
                $tanggal_lahir = parseDate($row[4]) ?? '1970-01-01';
                
                $kd_korp = $ref_korp[strtoupper(trim($row[5] ?? ''))] ?? null;
                $kd_pangkat = $ref_pkt[strtoupper(trim($row[6] ?? ''))] ?? null;
                $kd_matra = $ref_mtr[strtoupper(trim($row[7] ?? ''))] ?? null;
                $kd_satker = $ref_stk[strtoupper(trim($row[8] ?? ''))] ?? 'D13';

                $alamat = clean_input($row[9]);
                $nik = clean_input($row[10]);
                $no_hp = clean_input($row[11]);
                $g_txt = strtoupper(trim($row[12] ?? ''));
                $kd_gender = ($g_txt=='L'||$g_txt=='LAKI-LAKI')?'L':(($g_txt=='P'||$g_txt=='PEREMPUAN')?'P':null);

                // Riwayat
                $satker_lama = clean_input($row[13]);
                $no_kep_lama = clean_input($row[14]);
                $tmt_kep_lama = parseDate($row[15]);
                $no_sprint_lama = clean_input($row[16]);
                $tmt_sprint_lama = parseDate($row[17]);
                
                $no_kep_baru = clean_input($row[18]);
                $tmt_kep_baru = parseDate($row[19]);
                $no_sprint_baru = clean_input($row[20]);
                $tmt_sprint_baru = parseDate($row[21]);

                // Insert to Master
                $query = "INSERT INTO master_personel 
                          (nrp, nama, tempat_lahir, tanggal_lahir, korp, pangkat, matra, kd_satker, alamat, nik, no_hp, kd_gender,
                           satker_lama, no_kep_lama, tmt_kep_lama, no_sprint_lama, tmt_sprint_lama,
                           no_kep, tmt_kep, no_sprint, tmt_sprint)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                          ON DUPLICATE KEY UPDATE 
                          nama=VALUES(nama), tempat_lahir=VALUES(tempat_lahir), tanggal_lahir=VALUES(tanggal_lahir),
                          korp=VALUES(korp), pangkat=VALUES(pangkat), matra=VALUES(matra), kd_satker=VALUES(kd_satker),
                          alamat=VALUES(alamat), nik=VALUES(nik), no_hp=VALUES(no_hp), kd_gender=VALUES(kd_gender)";

                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "sssssssssssssssssssss", 
                    $nrp, $nama, $tempat_lahir, $tanggal_lahir, $kd_korp, $kd_pangkat, $kd_matra, $kd_satker, $alamat, $nik, $no_hp, $kd_gender,
                    $satker_lama, $no_kep_lama, $tmt_kep_lama, $no_sprint_lama, $tmt_sprint_lama,
                    $no_kep_baru, $tmt_kep_baru, $no_sprint_baru, $tmt_sprint_baru
                );

                if (mysqli_stmt_execute($stmt)) $sukses++; else $gagal++;
            }

            catat_log($_SESSION['user_id'], 'IMPORT DATA', "Import Excel: $sukses sukses, $gagal gagal.");
            $_SESSION['success'] = "Import Selesai! $sukses data masuk ke Buku Induk.";
            if ($gagal > 0) $_SESSION['error'] = "$gagal data gagal diimport.";

        } catch (Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Format file harus xls/xlsx";
    }

    header("Location: masterpersonel.php");
    exit();
}

function parseDate($val) {
    if (empty($val)) return null;
    try {
        if (is_numeric($val)) return Date::excelToDateTimeObject($val)->format('Y-m-d');
        $ts = strtotime($val);
        return $ts ? date('Y-m-d', $ts) : null;
    } catch (Exception $e) { return null; }
}

// === CATCH ALL: JIKA TIDAK ADA ACTION ===
// Jika script sampai sini, berarti tidak ada parameter export atau import.
// Redirect kembali agar tidak blank page.
header("Location: masterpersonel.php");
exit();
?>