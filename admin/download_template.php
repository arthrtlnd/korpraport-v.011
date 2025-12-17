<?php
require '../vendor/autoload.php'; // Pastikan path vendor benar

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

// Create new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// --- 1. SET HEADER KOLOM (WAJIB SAMA DENGAN URUTAN DI export_excel.php) ---
$headers = [
    'A' => 'No',
    'B' => 'NRP *',
    'C' => 'Nama Lengkap *',
    'D' => 'Tempat Lahir',
    'E' => 'Tanggal Lahir (YYYY-MM-DD)',
    'F' => 'Korp',
    'G' => 'Pangkat',
    'H' => 'Matra',
    'I' => 'Satker Saat Ini',
    'J' => 'Alamat',
    'K' => 'NIK',                // Posisi K = NIK (Indeks 10)
    'L' => 'No HP',
    'M' => 'Gender (L/P)',
    'N' => 'Satker Lama',
    'O' => 'No Kep Lama',
    'P' => 'TMT Kep Lama',
    'Q' => 'No Sprint Lama',
    'R' => 'TMT Sprint Lama',
    'S' => 'No Kep Baru',
    'T' => 'TMT Kep Baru',
    'U' => 'No Sprint Baru',
    'V' => 'TMT Sprint Baru'
];

// Tulis Header
foreach ($headers as $col => $title) {
    $sheet->setCellValue($col . '1', $title);
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// --- 2. STYLING HEADER ---
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '2E7D32'], // Hijau
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
];
$sheet->getStyle('A1:V1')->applyFromArray($headerStyle);
$sheet->getRowDimension('1')->setRowHeight(25);

// --- 3. CONTOH DATA (DUMMY) AGAR USER PAHAM FORMATNYA ---
$sheet->setCellValue('A2', '1');
$sheet->setCellValue('B2', '123456'); // NRP
$sheet->setCellValue('C2', 'Budi Santoso'); // Nama
$sheet->setCellValue('D2', 'Jakarta');
$sheet->setCellValue('E2', '1990-05-17'); // Format Tanggal
$sheet->setCellValue('F2', 'INF'); // Korp
$sheet->setCellValue('G2', 'KAPTEN'); // Pangkat
$sheet->setCellValue('H2', 'DARAT'); // Matra
$sheet->setCellValue('I2', 'DENMA MABES TNI'); // Satker
$sheet->setCellValue('J2', 'Jl. Merdeka No. 45');
$sheet->setCellValue('K2', '3171234567890001'); // NIK (Format Teks Panjang)
$sheet->setCellValue('L2', '081234567890'); // No HP
$sheet->setCellValue('M2', 'L'); // Gender
$sheet->setCellValue('N2', 'Kodam Jaya'); // Satker Lama
$sheet->setCellValue('O2', 'KEP/100/I/2018');
$sheet->setCellValue('P2', '2018-01-01');
$sheet->setCellValue('Q2', 'SPRIN/200/I/2018');
$sheet->setCellValue('R2', '2018-01-01');
$sheet->setCellValue('S2', 'KEP/300/I/2023');
$sheet->setCellValue('T2', '2023-01-01');
$sheet->setCellValue('U2', 'SPRIN/400/I/2023');
$sheet->setCellValue('V2', '2023-01-01');

// --- 4. FORMATTING SEL ---
// Format Kolom NRP, NIK, No HP agar dianggap Teks (bukan angka eksponensial)
$sheet->getStyle('B:B')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
$sheet->getStyle('K:K')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
$sheet->getStyle('L:L')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);

// Format Tanggal
$dateColumns = ['E', 'P', 'R', 'T', 'V'];
foreach ($dateColumns as $col) {
    $sheet->getStyle($col . '2:' . $col . '100')
          ->getNumberFormat()
          ->setFormatCode('yyyy-mm-dd');
}

// Judul File
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Template_Import_Personel_V3.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>