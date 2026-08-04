<?php

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../config/koneksi.php';

session_start();

$user_id = $_SESSION['user_id'];

// ======================
// AMBIL KELAS WALI KELAS
// ======================
$getKelas = mysqli_query($conn, "
    SELECT id_kelas
    FROM wali_kelas
    WHERE user_id = '$user_id'
");

$dataKelas = mysqli_fetch_assoc($getKelas);
$id_kelas = $dataKelas['id_kelas'] ?? 0;

// ======================
// FILTER
// ======================
$search     = $_GET['search'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$status     = $_GET['status'] ?? '';

// ======================
// QUERY
// ======================
$query = "
SELECT
    a.tanggal,
    s.nama,
    s.nisn,
    a.jam_masuk,
    a.status
FROM absensi a
JOIN siswa s ON s.id = a.id_siswa
WHERE s.id_kelas = '$id_kelas'
";

if (!empty($search)) {
    $query .= " AND (
        s.nama LIKE '%$search%'
        OR s.nisn LIKE '%$search%'
    )";
}

if (!empty($start_date) && !empty($end_date)) {
    $query .= " AND a.tanggal BETWEEN '$start_date' AND '$end_date'";
}

if (!empty($status)) {
    $query .= " AND a.status = '$status'";
}

$query .= " ORDER BY a.tanggal DESC";

$result = mysqli_query($conn, $query);

// ======================
// BUAT EXCEL
// ======================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle('Rekap Absensi');

// Header
$sheet->setCellValue('A1', 'NO');
$sheet->setCellValue('B1', 'TANGGAL');
$sheet->setCellValue('C1', 'NAMA SISWA');
$sheet->setCellValue('D1', 'NISN');
$sheet->setCellValue('E1', 'JAM MASUK');
$sheet->setCellValue('F1', 'STATUS');

// Style Header
$sheet->getStyle('A1:F1')->getFont()->setBold(true);

$rowNumber = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {

    $sheet->setCellValue('A' . $rowNumber, $no++);
    $sheet->setCellValue('B' . $rowNumber, date('d-m-Y', strtotime($row['tanggal'])));
    $sheet->setCellValue('C' . $rowNumber, $row['nama']);
    $sheet->setCellValue('D' . $rowNumber, $row['nisn']);
    $sheet->setCellValue('E' . $rowNumber, $row['jam_masuk']);
    $sheet->setCellValue('F' . $rowNumber, strtoupper($row['status']));

    $rowNumber++;
}

// Auto Width
foreach (range('A', 'F') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

// ======================
// DOWNLOAD FILE
// ======================
$filename = 'Rekap_Absensi_' . date('Ymd_His') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;