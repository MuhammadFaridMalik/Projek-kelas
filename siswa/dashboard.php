<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

// =====================
// AMBIL DATA SISWA
// =====================
$siswaQuery = mysqli_query($conn, "
    SELECT * FROM siswa WHERE user_id = '$user_id' LIMIT 1
");

$siswa = mysqli_fetch_assoc($siswaQuery);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

$id_siswa = $siswa['id'];
$nisn = $siswa['nisn'] ?? '-';

// =====================
// STATUS HARI INI
// =====================
$today = date('Y-m-d');

$absenHariIni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE id_siswa='$id_siswa' AND tanggal='$today'
    LIMIT 1
"));

$statusHariIni = $absenHariIni['status'] ?? 'belum';
$jamHariIni = $absenHariIni['jam_masuk'] ?? '-';

// =====================
// BULAN INI
// =====================
$bulan = date('m');
$tahun = date('Y');

// helper aman (biar tidak error YEAR/MONTH di beberapa kasus)
$whereBulan = "DATE_FORMAT(tanggal,'%m')='$bulan' AND DATE_FORMAT(tanggal,'%Y')='$tahun'";

// =====================
// STATISTIK
// =====================
$hadir = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM absensi 
    WHERE id_siswa='$id_siswa' 
    AND status='hadir' 
    AND $whereBulan
"))['total'] ?? 0;

$terlambat = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM absensi 
    WHERE id_siswa='$id_siswa' 
    AND status='terlambat' 
    AND $whereBulan
"))['total'] ?? 0;

$alpha = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM absensi 
    WHERE id_siswa='$id_siswa' 
    AND status='alpha' 
    AND $whereBulan
"))['total'] ?? 0;

$izin = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM izin 
    WHERE id_siswa='$id_siswa' 
    AND status='diterima'
    AND $whereBulan
"))['total'] ?? 0;

// =====================
// RIWAYAT (ABSENSI TERAKHIR)
// =====================
$riwayat = mysqli_query($conn, "
    SELECT * FROM absensi 
    WHERE id_siswa='$id_siswa'
    ORDER BY tanggal DESC
    LIMIT 5
");
?>

<!-- ===================== UI PRO ===================== -->

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 flex flex-col md:flex-row justify-between gap-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Halo, <?= htmlspecialchars($siswa['nama']) ?> 👋
        </h1>

        <p class="text-gray-500 text-sm">
            NISN: <?= $nisn ?>
        </p>

        <div class="mt-4 flex items-center gap-3">
            <span class="text-sm font-semibold text-gray-600">Status Hari Ini:</span>

            <?php if ($statusHariIni == 'hadir' || $statusHariIni == 'terlambat') { ?>
                <div class="px-3 py-1.5 rounded-lg bg-green-100 text-green-700 border border-green-200 text-sm font-bold">
                    ✔ SUDAH ABSEN (<?= $jamHariIni ?>)
                </div>
            <?php } elseif ($statusHariIni == 'izin') { ?>
                <div class="px-3 py-1.5 rounded-lg bg-blue-100 text-blue-700 border border-blue-200 text-sm font-bold">
                    📩 IZIN
                </div>
            <?php } else { ?>
                <div class="px-3 py-1.5 rounded-lg bg-red-100 text-red-700 border border-red-200 text-sm font-bold">
                    ✖ BELUM ABSEN
                </div>
            <?php } ?>

        </div>
    </div>

</div>

<!-- ===================== QR PRO ===================== -->
<div class="bg-gradient-to-br from-blue-600 to-blue-800 p-6 rounded-xl text-center text-white mb-8">

    <h2 class="font-bold mb-3">Kartu QR Siswa</h2>

    <img class="mx-auto bg-white p-3 rounded-lg shadow"
         src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($siswa['qr_code']) ?>"
         alt="QR">

    <p class="text-xs mt-3 opacity-80">
        Tunjukkan ke scanner sekolah
    </p>

    <div class="mt-3 text-sm font-semibold bg-white/20 inline-block px-3 py-1 rounded-lg">
        <?= htmlspecialchars($siswa['qr_code']) ?>
    </div>

</div>

<!-- ===================== STATISTIK PRO ===================== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

    <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
        <p class="text-green-600 text-2xl font-bold"><?= $hadir ?></p>
        <p class="text-xs text-gray-500">Hadir</p>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
        <p class="text-orange-500 text-2xl font-bold"><?= $terlambat ?></p>
        <p class="text-xs text-gray-500">Terlambat</p>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
        <p class="text-blue-600 text-2xl font-bold"><?= $izin ?></p>
        <p class="text-xs text-gray-500">Izin</p>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
        <p class="text-red-600 text-2xl font-bold"><?= $alpha ?></p>
        <p class="text-xs text-gray-500">Alpha</p>
    </div>

</div>

<!-- ===================== RIWAYAT PRO ===================== -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

    <h2 class="font-bold text-gray-800 mb-4">Riwayat Terakhir</h2>

    <div class="space-y-3">

        <?php while ($r = mysqli_fetch_assoc($riwayat)) { ?>
            <div class="flex justify-between items-center p-3 rounded-lg border">

                <div>
                    <p class="font-semibold text-sm"><?= $r['tanggal'] ?></p>
                    <p class="text-xs text-gray-500"><?= $r['jam_masuk'] ?></p>
                </div>

                <span class="text-xs font-bold px-3 py-1 rounded
                    <?= 
                        $r['status']=='hadir' ? 'bg-green-100 text-green-700' :
                        ($r['status']=='terlambat' ? 'bg-orange-100 text-orange-700' :
                        'bg-red-100 text-red-700')
                    ?>
                ">
                    <?= strtoupper($r['status']) ?>
                </span>

            </div>
        <?php } ?>

    </div>

</div>

<?php include '../layout/footer.php'; ?>