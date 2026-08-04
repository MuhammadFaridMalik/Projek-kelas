<?php

include '../layout/header.php';
include '../config/koneksi.php';

/*
|--------------------------------------------------------------------------
| VALIDASI ROLE
|--------------------------------------------------------------------------
*/

if ($_SESSION['role'] != 'wali_kelas') {

    header("Location: ../auth/logout.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA WALI KELAS
|--------------------------------------------------------------------------
*/

$user_id = $_SESSION['user_id'];

$queryWali = mysqli_query($conn, "
    SELECT 
        wali_kelas.id,
        wali_kelas.nama,
        id_kelas AS id_kelas,
        kelas.nama_kelas
    FROM wali_kelas
    JOIN kelas ON id_kelas = wali_kelas.id_kelas
    WHERE wali_kelas.user_id = '$user_id'
");

$dataWali = mysqli_fetch_assoc($queryWali);

$kelas_id   = $dataWali['id_kelas'];
$nama_kelas = $dataWali['nama_kelas'];
$nama_wali  = $dataWali['nama'];

/*
|--------------------------------------------------------------------------
| TOTAL SISWA
|--------------------------------------------------------------------------
*/

$totalSiswa = mysqli_num_rows(mysqli_query($conn, "
    SELECT id FROM siswa
    WHERE id_kelas = '$kelas_id'
"));

/*
|--------------------------------------------------------------------------
| TANGGAL HARI INI
|--------------------------------------------------------------------------
*/

$tanggal_hari_ini = date('Y-m-d');

/*
|--------------------------------------------------------------------------
| STATISTIK ABSENSI
|--------------------------------------------------------------------------
*/

$hadir = mysqli_num_rows(mysqli_query($conn, "
    SELECT absensi.id 
    FROM absensi
    JOIN siswa ON siswa.id = absensi.id_siswa
    WHERE siswa.id_kelas = '$kelas_id'
    AND absensi.tanggal = '$tanggal_hari_ini'
    AND absensi.status = 'hadir'
"));

$terlambat = mysqli_num_rows(mysqli_query($conn, "
    SELECT absensi.id 
    FROM absensi
    JOIN siswa ON siswa.id = absensi.id_siswa
    WHERE siswa.id_kelas = '$kelas_id'
    AND absensi.tanggal = '$tanggal_hari_ini'
    AND absensi.status = 'terlambat'
"));

$izin = mysqli_num_rows(mysqli_query($conn, "
    SELECT izin.id
    FROM izin
    JOIN siswa ON siswa.id = izin.id_siswa
    WHERE siswa.id_kelas = '$kelas_id'
    AND izin.status = 'pending'
"));

$alpha = $totalSiswa - ($hadir + $terlambat + $izin);

if($alpha < 0) {
    $alpha = 0;
}

/*
|--------------------------------------------------------------------------
| DATA VALIDASI IZIN
|--------------------------------------------------------------------------
*/

$queryIzin = mysqli_query($conn, "
    SELECT 
        izin.*,
        siswa.nama
    FROM izin
    JOIN siswa ON siswa.id = izin.id_siswa
    WHERE siswa.id_kelas = '$kelas_id'
    AND izin.status = 'pending'
    ORDER BY izin.id DESC
    LIMIT 5
");

/*
|--------------------------------------------------------------------------
| DATA TERLAMBAT & ALPHA
|--------------------------------------------------------------------------
*/

$queryPerhatian = mysqli_query($conn, "
    SELECT 
        absensi.*,
        siswa.nama
    FROM absensi
    JOIN siswa ON siswa.id = absensi.id_siswa
    WHERE siswa.id_kelas = '$kelas_id'
    AND absensi.tanggal = '$tanggal_hari_ini'
    AND (
        absensi.status = 'terlambat'
        OR absensi.status = 'alpha'
    )
    ORDER BY absensi.id DESC
    LIMIT 5
");

?>

<!-- Welcome Banner -->

<div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-6 sm:p-8 mb-8 text-white shadow-lg relative overflow-hidden">

    <div class="absolute top-[-20%] right-[-5%] w-64 h-64 bg-white/10 rounded-full mix-blend-overlay filter blur-2xl"></div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>

            <h1 class="text-2xl sm:text-3xl font-bold mb-2">
                Selamat Datang, <?= $nama_wali; ?> 👋
            </h1>

            <p class="text-blue-100 text-sm">
                Berikut adalah ringkasan absensi kelas 
                <strong class="text-white">
                    <?= $nama_kelas; ?>
                </strong>
                hari ini (<?= date('d M Y'); ?>).
            </p>

        </div>

        <div class="bg-white/20 border border-white/30 backdrop-blur-sm rounded-xl p-4 text-center min-w-[120px]">

            <p class="text-xs text-blue-100 mb-1 uppercase tracking-wider font-semibold">
                Total Siswa
            </p>

            <p class="text-3xl font-bold">
                <?= $totalSiswa; ?>
            </p>

        </div>

    </div>

</div>

<!-- Statistik -->

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Hadir -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between border-l-4 border-l-green-500">

        <div>

            <p class="text-sm font-medium text-gray-500 mb-1">
                Hadir Tepat Waktu
            </p>

            <h3 class="text-3xl font-bold text-gray-800">
                <?= $hadir; ?>
            </h3>

        </div>

        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-xl">

            <i class="fa-solid fa-user-check"></i>

        </div>

    </div>

    <!-- Terlambat -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between border-l-4 border-l-orange-500">

        <div>

            <p class="text-sm font-medium text-gray-500 mb-1">
                Terlambat
            </p>

            <h3 class="text-3xl font-bold text-gray-800">
                <?= $terlambat; ?>
            </h3>

        </div>

        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-xl">

            <i class="fa-solid fa-person-running"></i>

        </div>

    </div>

    <!-- Izin -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between border-l-4 border-l-purple-500">

        <div>

            <p class="text-sm font-medium text-gray-500 mb-1">
                Izin / Sakit
            </p>

            <h3 class="text-3xl font-bold text-gray-800">
                <?= $izin; ?>
            </h3>

        </div>

        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center text-xl">

            <i class="fa-solid fa-envelope-open-text"></i>

        </div>

    </div>

    <!-- Alpha -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between border-l-4 border-l-red-500">

        <div>

            <p class="text-sm font-medium text-gray-500 mb-1">
                Tanpa Keterangan
            </p>

            <h3 class="text-3xl font-bold text-gray-800">
                <?= $alpha; ?>
            </h3>

        </div>

        <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center text-xl">

            <i class="fa-solid fa-circle-xmark"></i>

        </div>

    </div>

</div>

<!-- Main Content -->

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- VALIDASI IZIN -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 lg:col-span-2 flex flex-col">

        <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-3">

            <h2 class="text-lg font-bold text-gray-800">

                <i class="fa-solid fa-bell text-yellow-500 mr-2"></i>

                Perlu Validasi Anda

            </h2>

            <a href="validasi_izin.php"
            class="text-sm text-blue-600 font-medium hover:underline">

                Lihat Semua

            </a>

        </div>

        <div class="space-y-4 flex-grow">

            <?php if(mysqli_num_rows($queryIzin) > 0) { ?>

                <?php while($izinData = mysqli_fetch_assoc($queryIzin)) { ?>

                <div class="border border-gray-100 rounded-lg p-4 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center bg-gray-50/50 hover:bg-gray-50 transition-colors">

                    <div class="flex items-start gap-3">

                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($izinData['nama']); ?>&background=0D8ABC&color=fff"
                        class="w-10 h-10 rounded-full object-cover">

                        <div>

                            <h4 class="font-bold text-gray-800 text-sm">
                                <?= $izinData['nama']; ?>
                            </h4>

                            <div class="flex items-center gap-2 mt-1">

                                <span class="bg-purple-100 text-purple-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase">

                                    <?= $izinData['jenis_izin']; ?>

                                </span>

                                <span class="text-xs text-gray-500">

                                    <?= $izinData['tanggal_mulai']; ?>

                                </span>

                            </div>

                            <p class="text-xs text-gray-600 mt-2 line-clamp-1">

                                <?= $izinData['keterangan']; ?>

                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">

                        <a href="proses_validasi.php?id=<?= $izinData['id']; ?>&aksi=setujui"
                        class="flex-1 sm:flex-none text-center text-xs font-medium text-white bg-green-600 hover:bg-green-700 px-3 py-1.5 rounded transition-colors shadow-sm">

                            <i class="fa-solid fa-check mr-1"></i>

                            Setujui

                        </a>

                        <a href="proses_validasi.php?id=<?= $izinData['id']; ?>&aksi=tolak"
                        class="flex-1 sm:flex-none text-center text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded transition-colors">

                            Tolak

                        </a>

                    </div>

                </div>

                <?php } ?>

            <?php } else { ?>

                <div class="text-center py-10 text-gray-500">

                    Tidak ada pengajuan izin.

                </div>

            <?php } ?>

        </div>

    </div>

    <!-- PERLU PERHATIAN -->

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5 border-b border-gray-100 pb-3">

            <i class="fa-solid fa-triangle-exclamation text-red-500 mr-2"></i>

            Perlu Perhatian

        </h2>

        <p class="text-xs text-gray-500 mb-4">

            Siswa terlambat atau alpha hari ini.

        </p>

        <ul class="space-y-4">

            <?php if(mysqli_num_rows($queryPerhatian) > 0) { ?>

                <?php while($perhatian = mysqli_fetch_assoc($queryPerhatian)) { ?>

                <li class="flex items-center justify-between">

                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-full 
                        <?= $perhatian['status'] == 'terlambat'
                        ? 'bg-orange-100 text-orange-600'
                        : 'bg-red-100 text-red-600'; ?>
                        flex items-center justify-center text-sm">

                            <i class="fa-solid 
                            <?= $perhatian['status'] == 'terlambat'
                            ? 'fa-clock'
                            : 'fa-xmark'; ?>">
                            </i>

                        </div>

                        <div>

                            <p class="text-sm font-bold text-gray-800">

                                <?= $perhatian['nama']; ?>

                            </p>

                            <p class="text-[10px] font-medium
                            <?= $perhatian['status'] == 'terlambat'
                            ? 'text-orange-600'
                            : 'text-red-600'; ?>">

                                <?= ucfirst($perhatian['status']); ?>

                            </p>

                        </div>

                    </div>

                </li>

                <?php } ?>

            <?php } else { ?>

                <li class="text-sm text-gray-500">

                    Tidak ada data.

                </li>

            <?php } ?>

        </ul>

        <div class="mt-6 pt-4 border-t border-gray-100">

            <a href="rekap_kelas.php"
            class="w-full block text-center bg-gray-50 hover:bg-gray-100 text-gray-700 text-sm font-medium py-2 rounded-lg transition-colors border border-gray-200">

                Lihat Rekap Lengkap

            </a>

        </div>

    </div>

</div>

<?php include '../layout/footer.php'; ?>