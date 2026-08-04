<?php

include '../config/koneksi.php';

header('Content-Type: application/json');

/*
|--------------------------------------------------------------------------
| VALIDASI REQUEST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Request tidak valid'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL QR / NISN
|--------------------------------------------------------------------------
*/

$kode = trim(mysqli_real_escape_string($conn, $_POST['kode'] ?? ''));

echo json_encode([
    'debug_qr' => $kode
]);
exit;

/*
|--------------------------------------------------------------------------
| VALIDASI KOSONG
|--------------------------------------------------------------------------
*/

if (empty($kode)) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'QR Code atau NISN kosong'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| CARI SISWA
|--------------------------------------------------------------------------
*/

$siswa = mysqli_query($conn, "

    SELECT
        siswa.*,
        kelas.nama_kelas

    FROM siswa

    LEFT JOIN kelas
        ON kelas.id = siswa.id_kelas

    WHERE siswa.qr_code='$kode'
    OR siswa.nisn='$kode'

");

/*
|--------------------------------------------------------------------------
| SISWA TIDAK DITEMUKAN
|--------------------------------------------------------------------------
*/

if (mysqli_num_rows($siswa) <= 0) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Siswa tidak ditemukan'

    ]);

    exit;
}

$data = mysqli_fetch_assoc($siswa);

/*
|--------------------------------------------------------------------------
| TANGGAL & JAM
|--------------------------------------------------------------------------
*/

$tanggal = date('Y-m-d');
$jam     = date('H:i:s');

/*
|--------------------------------------------------------------------------
| CEK SUDAH ABSEN
|--------------------------------------------------------------------------
*/

$cek_absen = mysqli_query($conn, "

    SELECT *
    FROM absensi

    WHERE id_siswa='".$data['id']."'
    AND tanggal='$tanggal'

");

if (mysqli_num_rows($cek_absen) > 0) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Siswa sudah absen hari ini'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL SETTING ABSENSI
|--------------------------------------------------------------------------
*/

$setting = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT *
    FROM setting_absensi
    LIMIT 1

"));

/*
|--------------------------------------------------------------------------
| CEK HARI AKTIF
|--------------------------------------------------------------------------
*/

$hari_ini = [

    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu'

];

$hari = $hari_ini[date('l')];

/*
|--------------------------------------------------------------------------
| VALIDASI HARI AKTIF
|--------------------------------------------------------------------------
*/

if (!str_contains($setting['hari_aktif'], $hari)) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Absensi hari ini tidak aktif'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI JAM ABSEN
|--------------------------------------------------------------------------
*/

if ($jam < $setting['jam_mulai']) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Absensi belum dibuka'

    ]);

    exit;
}

if ($jam > $setting['jam_tutup']) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Jam absensi sudah ditutup'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| STATUS ABSENSI
|--------------------------------------------------------------------------
*/

if ($jam <= $setting['batas_terlambat']) {

    $status = 'hadir';

} else {

    $status = 'terlambat';
}

/*
|--------------------------------------------------------------------------
| SIMPAN ABSENSI
|--------------------------------------------------------------------------
*/

$insert = mysqli_query($conn, "

    INSERT INTO absensi(

        id_siswa,
        tanggal,
        jam_masuk,
        status

    ) VALUES(

        '".$data['id']."',
        '$tanggal',
        '$jam',
        '$status'

    )

");

/*
|--------------------------------------------------------------------------
| GAGAL INSERT
|--------------------------------------------------------------------------
*/

if (!$insert) {

    echo json_encode([

        'status'  => 'error',
        'message' => 'Gagal menyimpan absensi'

    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| RESPONSE SUCCESS
|--------------------------------------------------------------------------
*/

echo json_encode([

    'status' => 'success',

    'nama'   => $data['nama'],

    'nisn'   => $data['nisn'],

    'kelas'  => $data['nama_kelas'],

    'jam'    => $jam,

    'absen_status' => strtoupper($status)

]);

?>