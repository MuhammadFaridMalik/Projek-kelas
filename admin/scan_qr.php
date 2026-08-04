<?php
include '../config/koneksi.php';

date_default_timezone_set('Asia/Jakarta');

/*
|--------------------------------------------------------------------------
| PROSES AJAX ABSENSI
|--------------------------------------------------------------------------
*/

if (isset($_POST['scan_qr'])) {

    header('Content-Type: application/json');

    $qr_code = mysqli_real_escape_string($conn, $_POST['scan_qr']);

    $today = date('Y-m-d');
    $jam   = date('H:i:s');
    $hari  = date('l');

    // Translate hari
    $hariIndo = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
        'Sunday'    => 'Minggu'
    ];

    $hariSekarang = $hariIndo[$hari];

    // Setting absensi
    $settingQuery = mysqli_query($conn, "
        SELECT * FROM setting_absensi LIMIT 1
    ");

    if (!$settingQuery || mysqli_num_rows($settingQuery) == 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Setting absensi belum dibuat'
        ]);
        exit;
    }

    $setting = mysqli_fetch_assoc($settingQuery);

    // Hari aktif
    $hariAktif = explode(',', $setting['hari_aktif']);

    if (!in_array($hariSekarang, $hariAktif)) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Absensi hari ini ditutup'
        ]);
        exit;
    }

    // Cek jam
    if ($jam < $setting['jam_mulai'] || $jam > $setting['jam_tutup']) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Absensi di luar jam aktif'
        ]);
        exit;
    }

    // Cari siswa
    $siswaQuery = mysqli_query($conn, "
        SELECT siswa.*, kelas.nama_kelas
        FROM siswa
        JOIN kelas ON siswa.id_kelas = kelas.id
        WHERE siswa.qr_code = '$qr_code'
        OR siswa.nisn = '$qr_code'
    ");

    if (!$siswaQuery || mysqli_num_rows($siswaQuery) == 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Siswa tidak ditemukan'
        ]);
        exit;
    }

    $siswa = mysqli_fetch_assoc($siswaQuery);

    // Cek sudah absen
    $cek = mysqli_num_rows(mysqli_query($conn, "
        SELECT * FROM absensi
        WHERE id_siswa = '$siswa[id]'
        AND tanggal = '$today'
    "));

    if ($cek > 0) {

        echo json_encode([
            'status' => 'duplicate',
            'message' => 'Siswa sudah absen hari ini',
            'nama' => $siswa['nama'],
            'nisn' => $siswa['nisn'],
            'kelas' => $siswa['nama_kelas'],
            'jam' => $jam,
            'kehadiran' => 'SUDAH ABSEN'
        ]);
        exit;
    }

    // Status hadir / terlambat
    $status = ($jam <= $setting['batas_terlambat'])
        ? 'hadir'
        : 'terlambat';

    // Simpan absensi
    $insert = mysqli_query($conn, "
        INSERT INTO absensi (
            id_siswa,
            tanggal,
            jam_masuk,
            status
        ) VALUES (
            '$siswa[id]',
            '$today',
            '$jam',
            '$status'
        )
    ");

    if (!$insert) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Absensi berhasil',
        'nama' => $siswa['nama'],
        'nisn' => $siswa['nisn'],
        'kelas' => $siswa['nama_kelas'],
        'jam' => $jam,
        'kehadiran' => strtoupper($status)
    ]);

    exit;
}

include '../layout/header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Absensi Siswa
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            Gunakan Webcam, Scanner Fisik, atau Input Manual
        </p>
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- KIRI -->
    <div class="lg:col-span-2 flex flex-col gap-6">

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
            <h3 class="font-bold text-blue-800">
                Scanner Aktif
            </h3>

            <p class="text-sm text-blue-600 mt-1">
                Scanner fisik otomatis terdeteksi
            </p>
        </div>
        <!-- INPUT MANUAL -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

            <h2 class="text-sm font-bold text-gray-800 mb-3">
                Input Manual
            </h2>

            <form id="form-manual" class="flex gap-2">

                <input type="text"
                    id="manual_input"
                    class="w-full border rounded-lg px-4 py-2"
                    placeholder="Masukkan NISN / QR CODE">

                <button type="submit"
                    class="bg-gray-800 text-white px-5 rounded-lg">

                    Absen

                </button>

            </form>

        </div>

    </div>

    <!-- KANAN -->
    <div class="flex flex-col gap-6">

        <!-- HASIL -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

            <div id="scan-badge"
                class="bg-gray-500 text-white text-center py-2 font-bold">

                MENUNGGU SCAN

            </div>

            <div class="p-6 text-center">

                <h3 id="scan-name"
                    class="text-xl font-bold text-gray-800">

                    -

                </h3>

                <p id="scan-info"
                    class="text-sm text-gray-500 mt-2">

                    Belum ada scan

                </p>

                <div class="mt-4 bg-gray-50 rounded-lg p-3">

                    <div class="flex justify-between text-sm">
                        <span>Jam</span>
                        <span id="scan-time">-</span>
                    </div>

                    <div class="flex justify-between text-sm mt-2">
                        <span>Status</span>
                        <span id="scan-status">-</span>
                    </div>

                </div>

            </div>

        </div>

        <!-- RIWAYAT -->
        <div class="bg-white rounded-xl shadow-sm border p-6">

            <h2 class="font-bold mb-4">
                Riwayat Hari Ini
            </h2>

            <div id="history-list">

                <?php

                $history = mysqli_query($conn, "
                    SELECT absensi.*, siswa.nama, kelas.nama_kelas
                    FROM absensi
                    JOIN siswa ON absensi.id_siswa = siswa.id
                    JOIN kelas ON siswa.id_kelas = kelas.id
                    WHERE tanggal = CURDATE()
                    ORDER BY absensi.id DESC
                    LIMIT 10
                ");

                while ($row = mysqli_fetch_assoc($history)) :
                ?>

                    <div class="flex justify-between border-b py-2">

                        <div>
                            <p class="font-bold text-sm">
                                <?= $row['nama']; ?>
                            </p>

                            <p class="text-xs text-gray-500">
                                <?= $row['nama_kelas']; ?>
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-xs">
                                <?= $row['jam_masuk']; ?>
                            </p>

                            <p class="text-xs font-bold text-green-600">
                                <?= strtoupper($row['status']); ?>
                            </p>
                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    </div>

</div>

<script>

let isProcessing = false;
let html5QrCode = null;

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | PROSES ABSENSI
    |--------------------------------------------------------------------------
    */

    function processScannedData(data, source) {

        if (isProcessing) return;

        isProcessing = true;

        fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'scan_qr=' + encodeURIComponent(data)
        })

        .then(response => response.json())

        .then(res => {

            console.log(res);

            /*
            |--------------------------------------------------------------------------
            | BADGE
            |--------------------------------------------------------------------------
            */

            const badge = document.getElementById('scan-badge');

            if (res.status === 'success') {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 2500,
                    showConfirmButton: false
                });

                badge.className =
                    'bg-green-500 text-white text-center py-2 font-bold';

                badge.innerHTML = 'BERHASIL ABSEN';

            } else if (res.status === 'duplicate') {

                Swal.fire({
                    icon: 'warning',
                    title: 'Sudah Absen',
                    text: res.message,
                    timer: 2500,
                    showConfirmButton: false
                });

                badge.className =
                    'bg-yellow-500 text-white text-center py-2 font-bold';

                badge.innerHTML = 'SUDAH ABSEN';

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: res.message,
                    timer: 2500,
                    showConfirmButton: false
                });

                badge.className =
                    'bg-red-500 text-white text-center py-2 font-bold';

                badge.innerHTML = 'SCAN GAGAL';
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE CARD
            |--------------------------------------------------------------------------
            */

            if (res.nama) {

                document.getElementById('scan-name').innerHTML =
                    res.nama;

                document.getElementById('scan-info').innerHTML =
                    res.nisn + ' • ' + res.kelas +
                    '<br><span class="text-blue-500 text-xs">Via ' + source + '</span>';

                document.getElementById('scan-time').innerHTML =
                    res.jam;

                document.getElementById('scan-status').innerHTML =
                    res.kehadiran;
            }

            /*
            |--------------------------------------------------------------------------
            | RESET PROCESS
            |--------------------------------------------------------------------------
            */

            setTimeout(() => {

                isProcessing = false;

            }, 3000);

        })

        .catch(error => {

            console.log(error);

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan sistem'
            });

            isProcessing = false;

        });

    }

    /*
    |--------------------------------------------------------------------------
    | INPUT MANUAL
    |--------------------------------------------------------------------------
    */

    const formManual = document.getElementById('form-manual');

    formManual.addEventListener('submit', function(e) {

        e.preventDefault();

        let data = document
            .getElementById('manual_input')
            .value
            .trim();

        if (data !== '') {

            processScannedData(data, 'Input Manual');

            document.getElementById('manual_input').value = '';
        }

    });

    /*
    |--------------------------------------------------------------------------
    | SCANNER FISIK
    |--------------------------------------------------------------------------
    */

    let scanBuffer = '';
    let scanTimer;

    document.addEventListener('keydown', function(e) {

        if (
            e.target.tagName === 'INPUT' ||
            e.target.tagName === 'TEXTAREA'
        ) {
            return;
        }

        clearTimeout(scanTimer);

        scanTimer = setTimeout(() => {

            scanBuffer = '';

        }, 100);

        if (e.key === 'Enter') {

            if (scanBuffer.length > 0) {

                processScannedData(scanBuffer, 'Scanner Fisik');

                scanBuffer = '';
            }

        } else if (e.key.length === 1) {

            scanBuffer += e.key;
        }

    });

});

</script>

<?php include '../layout/footer.php'; ?>