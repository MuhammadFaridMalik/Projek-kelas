<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// =====================
// GET SISWA LOGIN
// =====================
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM siswa WHERE user_id = '$user_id'
"));

$id_siswa = $siswa['id'] ?? 0;

// =====================
// FILTER
// =====================
$bulan_filter = $_GET['bulan_filter'] ?? date('Y-m');
$status_filter = $_GET['status'] ?? '';

// pecah bulan
$bulan = date('m', strtotime($bulan_filter));
$tahun = date('Y', strtotime($bulan_filter));

// =====================
// QUERY ABSENSI
// =====================
$whereStatus = "";

if ($status_filter != '') {
    if ($status_filter == 'izin') {
        $whereStatus = "AND status IN ('izin','sakit')";
    } else {
        $whereStatus = "AND status='$status_filter'";
    }
}

$riwayat = mysqli_query($conn, "
    SELECT * FROM absensi
    WHERE id_siswa='$id_siswa'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    $whereStatus
    ORDER BY tanggal DESC
");

// =====================
// STATISTIK
// =====================
function countAbsensi($conn, $id_siswa, $status, $bulan, $tahun) {
    $q = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM absensi 
        WHERE id_siswa='$id_siswa'
        AND status='$status'
        AND MONTH(tanggal)='$bulan'
        AND YEAR(tanggal)='$tahun'
    ");
    return mysqli_fetch_assoc($q)['total'] ?? 0;
}

$hadir = countAbsensi($conn, $id_siswa, 'hadir', $bulan, $tahun);
$terlambat = countAbsensi($conn, $id_siswa, 'terlambat', $bulan, $tahun);
$alpha = countAbsensi($conn, $id_siswa, 'alpha', $bulan, $tahun);

// izin + sakit (ambil dari tabel izin juga)
$izin = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM izin
    WHERE id_siswa='$id_siswa'
    AND status='diterima'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
"))['total'] ?? 0;

?>

<!-- ===================== HEADER ===================== -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Absensi Saya</h1>
        <p class="text-gray-500 text-sm mt-1">Pantau catatan kehadiran Anda.</p>
    </div>

    <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-2 rounded-lg text-sm font-bold">
        Bulan: <?= date('F Y', strtotime($bulan_filter)) ?>
    </div>
</div>

<!-- ===================== STATISTIK ===================== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white p-4 rounded-xl border">
        <p class="text-xs font-bold text-gray-500">Hadir</p>
        <h3 class="text-2xl font-black"><?= $hadir ?></h3>
    </div>

    <div class="bg-white p-4 rounded-xl border">
        <p class="text-xs font-bold text-gray-500">Terlambat</p>
        <h3 class="text-2xl font-black"><?= $terlambat ?></h3>
    </div>

    <div class="bg-white p-4 rounded-xl border">
        <p class="text-xs font-bold text-gray-500">Izin/Sakit</p>
        <h3 class="text-2xl font-black"><?= $izin ?></h3>
    </div>

    <div class="bg-white p-4 rounded-xl border">
        <p class="text-xs font-bold text-gray-500">Alpha</p>
        <h3 class="text-2xl font-black"><?= $alpha ?></h3>
    </div>

</div>

<!-- ===================== FILTER ===================== -->
<div class="p-5 border-b border-gray-100 bg-gray-50/50">
<form method="GET" class="flex flex-col sm:flex-row gap-4">

    <input type="month" name="bulan_filter"
        value="<?= $bulan_filter ?>"
        class="border px-3 py-2 rounded-lg">

    <select name="status" class="border px-3 py-2 rounded-lg">
        <option value="">Semua Status</option>
        <option value="hadir" <?= $status_filter=='hadir'?'selected':'' ?>>Hadir</option>
        <option value="terlambat" <?= $status_filter=='terlambat'?'selected':'' ?>>Terlambat</option>
        <option value="izin" <?= $status_filter=='izin'?'selected':'' ?>>Izin/Sakit</option>
        <option value="alpha" <?= $status_filter=='alpha'?'selected':'' ?>>Alpha</option>
    </select>

    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
        Filter
    </button>

</form>
</div>

<!-- ===================== TABLE ===================== -->
<div class="overflow-x-auto">
<table class="w-full text-sm">
<thead>
<tr class="text-left text-gray-500 border-b">
    <th class="p-4">No</th>
    <th>Hari/Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Keterangan</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($r = mysqli_fetch_assoc($riwayat)) { ?>

<tr class="border-b hover:bg-gray-50">
    <td class="p-4"><?= $no++ ?></td>
    <td><?= date('l, d M Y', strtotime($r['tanggal'])) ?></td>
    <td><?= $r['jam_masuk'] ?? '-' ?></td>

    <td>
        <?php if($r['status']=='hadir'){ ?>
            <span class="text-green-600 font-bold">HADIR</span>
        <?php } elseif($r['status']=='terlambat'){ ?>
            <span class="text-orange-600 font-bold">TERLAMBAT</span>
        <?php } else { ?>
            <span class="text-red-600 font-bold"><?= strtoupper($r['status']) ?></span>
        <?php } ?>
    </td>

    <td><?= $r['keterangan'] ?? '-' ?></td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

<?php include '../layout/footer.php'; ?>