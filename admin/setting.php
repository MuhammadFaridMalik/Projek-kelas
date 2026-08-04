<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php

include '../layout/header.php';
include '../config/koneksi.php';

date_default_timezone_set('Asia/Jakarta');

/*
|--------------------------------------------------------------------------
| SIMPAN PENGATURAN
|--------------------------------------------------------------------------
*/

if (isset($_POST['simpan'])) {

    $jam_mulai       = $_POST['jam_mulai'];
    $batas_terlambat = $_POST['batas_terlambat'];
    $jam_tutup       = $_POST['jam_tutup'];

    $hari_aktif = '';

    if (isset($_POST['hari_aktif'])) {
        $hari_aktif = implode(',', $_POST['hari_aktif']);
    }

    if (
        empty($jam_mulai) ||
        empty($batas_terlambat) ||
        empty($jam_tutup) ||
        empty($hari_aktif)
    ) {

        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Form Kosong',
                text: 'Semua pengaturan wajib diisi',
                confirmButtonColor: '#2563eb'
            });
        </script>
        ";

    } else {

        $cek = mysqli_query($conn, "SELECT * FROM setting_absensi");

        if (mysqli_num_rows($cek) > 0) {

            mysqli_query($conn, "
                UPDATE setting_absensi
                SET
                    jam_mulai='$jam_mulai',
                    batas_terlambat='$batas_terlambat',
                    jam_tutup='$jam_tutup',
                    hari_aktif='$hari_aktif'
            ");

        } else {

            mysqli_query($conn, "
                INSERT INTO setting_absensi(
                    jam_mulai,
                    batas_terlambat,
                    jam_tutup,
                    hari_aktif
                )
                VALUES(
                    '$jam_mulai',
                    '$batas_terlambat',
                    '$jam_tutup',
                    '$hari_aktif'
                )
            ");
        }

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Pengaturan berhasil disimpan',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location='setting.php';
            });
        </script>
        ";
    }
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA PENGATURAN
|--------------------------------------------------------------------------
*/

$pengaturan = mysqli_query($conn, "SELECT * FROM setting_absensi LIMIT 1");
$p = mysqli_fetch_assoc($pengaturan);

$jam_mulai       = $p['jam_mulai'] ?? '06:00';
$batas_terlambat = $p['batas_terlambat'] ?? '07:00';
$jam_tutup       = $p['jam_tutup'] ?? '09:00';
$hari_aktif      = explode(',', $p['hari_aktif'] ?? 'Senin,Selasa,Rabu,Kamis,Jumat');

/*
|--------------------------------------------------------------------------
| STATUS SCANNER
|--------------------------------------------------------------------------
*/

$hari_ini = date('l');

$translateHari = [
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
    'Sunday'    => 'Minggu'
];

$hari_sekarang = $translateHari[$hari_ini];

$jam_sekarang = date('H:i');

$status_scanner = 'TUTUP';
$warna_status = 'red';

if (
    in_array($hari_sekarang, $hari_aktif) &&
    $jam_sekarang >= $jam_mulai &&
    $jam_sekarang <= $jam_tutup
) {

    $status_scanner = 'BUKA / AKTIF';
    $warna_status = 'green';
}

?>

<!-- Page Header -->

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Pengaturan Sistem Absensi
    </h1>

    <p class="text-gray-500 text-sm mt-1">
        Konfigurasi waktu operasional scanner dan hari aktif sekolah.
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- FORM -->

    <div class="lg:col-span-2">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <form method="POST">

                <!-- WAKTU -->

                <div class="p-6 sm:p-8 border-b border-gray-100">

                    <h2 class="text-lg font-bold text-gray-800 mb-5 flex items-center gap-2">
                        <i class="fa-regular fa-clock text-blue-600"></i>
                        Pengaturan Waktu
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jam Buka Scanner
                            </label>

                            <input
                                type="time"
                                name="jam_mulai"
                                value="<?= $jam_mulai; ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Batas Terlambat
                            </label>

                            <input
                                type="time"
                                name="batas_terlambat"
                                value="<?= $batas_terlambat; ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-orange-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jam Tutup Absen
                            </label>

                            <input
                                type="time"
                                name="jam_tutup"
                                value="<?= $jam_tutup; ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500"
                            >
                        </div>

                    </div>

                </div>

                <!-- HARI AKTIF -->

                <div class="p-6 sm:p-8">

                    <h2 class="text-lg font-bold text-gray-800 mb-5 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check text-blue-600"></i>
                        Hari Kerja / Aktif
                    </h2>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                        <?php

                        $hari = [
                            'Senin',
                            'Selasa',
                            'Rabu',
                            'Kamis',
                            'Jumat',
                            'Sabtu',
                            'Minggu'
                        ];

                        foreach($hari as $h) {

                        ?>

                        <label class="relative flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">

                            <input
                                type="checkbox"
                                name="hari_aktif[]"
                                value="<?= $h; ?>"
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded"
                                <?= in_array($h, $hari_aktif) ? 'checked' : ''; ?>
                            >

                            <span class="ml-3 text-sm font-medium text-gray-700">
                                <?= $h; ?>
                            </span>

                        </label>

                        <?php } ?>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">

                    <button
                        type="reset"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        name="simpan"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition-colors flex items-center gap-2"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Pengaturan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- SIDEBAR -->

    <div class="lg:col-span-1">

        <!-- PANDUAN -->

        <div class="bg-blue-50 rounded-xl border border-blue-100 p-6 mb-6">

            <div class="flex items-center gap-3 mb-4">

                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-circle-info"></i>
                </div>

                <h3 class="font-bold text-blue-900">
                    Panduan Sistem
                </h3>

            </div>

            <ul class="text-sm text-blue-800 space-y-3 list-disc pl-5">
                <li>Timezone server wajib Asia/Jakarta.</li>
                <li>Status terlambat otomatis setelah batas waktu.</li>
                <li>Hari nonaktif tidak dapat melakukan scan QR.</li>
            </ul>

        </div>

        <!-- STATUS -->

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

            <h3 class="font-bold text-gray-800 mb-4">
                Status Layanan Saat Ini
            </h3>

            <div class="flex items-center justify-between py-2 border-b border-gray-100">

                <span class="text-sm text-gray-500">
                    Waktu Server
                </span>

                <span class="text-sm font-bold text-gray-800">
                    <?= date('H:i:s'); ?> WIB
                </span>

            </div>

            <div class="flex items-center justify-between py-2 border-b border-gray-100">

                <span class="text-sm text-gray-500">
                    Hari Server
                </span>

                <span class="text-sm font-bold text-gray-800">
                    <?= $hari_sekarang; ?>
                </span>

            </div>

            <div class="flex items-center justify-between py-2 mt-2">

                <span class="text-sm text-gray-500">
                    Status Scanner
                </span>

                <?php if($warna_status == 'green') { ?>

                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                        <?= $status_scanner; ?>
                    </span>

                <?php } else { ?>

                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">
                        <?= $status_scanner; ?>
                    </span>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php include '../layout/footer.php'; ?>