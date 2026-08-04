<?php
include '../layout/header.php';
include '../config/koneksi.php';

/* =========================
   BASIC DATA
========================= */

$total_siswa = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM siswa
"))['total'] ?? 0;

$total_kelas = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM kelas
"))['total'] ?? 0;

$today = date('Y-m-d');

/* =========================
   ABSENSI HARI INI
========================= */

$hadir = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM absensi
    WHERE tanggal='$today' AND status='hadir'
"))['total'] ?? 0;

$terlambat = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM absensi
    WHERE tanggal='$today' AND status='terlambat'
"))['total'] ?? 0;

$alpha = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM absensi
    WHERE tanggal='$today' AND status='alpha'
"))['total'] ?? 0;

$izin = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total FROM izin
    WHERE tanggal='$today' AND status='diterima'
"))['total'] ?? 0;

/* =========================
   PERSENTASE KEHADIRAN
========================= */

$total_absen = $hadir + $terlambat + $alpha + $izin;
$rate = $total_absen > 0 ? round(($hadir / $total_absen) * 100, 1) : 0;

/* =========================
   INSIGHT SYSTEM
========================= */

if ($terlambat > $hadir) {
    $insight = "⚠️ Keterlambatan lebih tinggi dari kehadiran";
} elseif ($rate >= 90) {
    $insight = "✅ Disiplin siswa sangat baik hari ini";
} elseif ($rate >= 75) {
    $insight = "📊 Kehadiran cukup stabil";
} else {
    $insight = "🚨 Perlu perhatian: kehadiran rendah";
}

/* =========================
   CHART DATA (7 HARI)
========================= */

$labels = [];
$data_hadir = [];
$data_terlambat = [];
$data_alpha = [];

for ($i = 6; $i >= 0; $i--) {

    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d M', strtotime($date));

    $data_hadir[] = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT COUNT(*) AS total FROM absensi
        WHERE tanggal='$date' AND status='hadir'
    "))['total'] ?? 0;

    $data_terlambat[] = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT COUNT(*) AS total FROM absensi
        WHERE tanggal='$date' AND status='terlambat'
    "))['total'] ?? 0;

    $data_alpha[] = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT COUNT(*) AS total FROM absensi
        WHERE tanggal='$date' AND status='alpha'
    "))['total'] ?? 0;
}

/* =========================
   RANKING KELAS
========================= */

$ranking = mysqli_query($conn,"
    SELECT k.nama_kelas,
    COUNT(a.id) AS total_hadir
    FROM absensi a
    JOIN siswa s ON s.id = a.id_siswa
    JOIN kelas k ON k.id = s.id_kelas
    WHERE a.status='hadir' AND a.tanggal='$today'
    GROUP BY k.id
    ORDER BY total_hadir DESC
    LIMIT 5
");
?>

<!-- ===================== HEADER ===================== -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Dashboard Admin
    </h1>
    <p class="text-gray-500 text-sm">
        <?= date('d M Y') ?> • <?= $insight ?>
    </p>
</div>

<!-- ===================== KPI CARDS ===================== -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">

    <div class="bg-white p-5 rounded-xl border shadow-sm">
        <p class="text-gray-500 text-sm">Siswa</p>
        <h2 class="text-2xl font-bold"><?= $total_siswa ?></h2>
    </div>

    <div class="bg-green-50 p-5 rounded-xl border border-green-200">
        <p class="text-green-600 text-sm">Hadir</p>
        <h2 class="text-2xl font-bold text-green-700"><?= $hadir ?></h2>
    </div>

    <div class="bg-orange-50 p-5 rounded-xl border border-orange-200">
        <p class="text-orange-600 text-sm">Terlambat</p>
        <h2 class="text-2xl font-bold text-orange-700"><?= $terlambat ?></h2>
    </div>

    <div class="bg-red-50 p-5 rounded-xl border border-red-200">
        <p class="text-red-600 text-sm">Alpha</p>
        <h2 class="text-2xl font-bold text-red-700"><?= $alpha ?></h2>
    </div>

    <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
        <p class="text-blue-600 text-sm">Rate</p>
        <h2 class="text-2xl font-bold text-blue-700"><?= $rate ?>%</h2>
    </div>

</div>

<!-- ===================== CHART ===================== -->
<div class="bg-white p-6 rounded-xl border shadow-sm mb-6">
    <h2 class="font-bold text-gray-800 mb-4">Grafik Absensi 7 Hari</h2>

    <canvas id="chart"></canvas>
</div>

<!-- ===================== BOTTOM GRID ===================== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Ranking Kelas -->
    <div class="bg-white p-6 rounded-xl border shadow-sm">
        <h2 class="font-bold mb-4">Ranking Kelas (Hadir Hari Ini)</h2>

        <?php while ($r = mysqli_fetch_assoc($ranking)) { ?>
            <div class="flex justify-between border-b py-2 text-sm">
                <span><?= $r['nama_kelas'] ?></span>
                <span class="font-bold text-green-600"><?= $r['total_hadir'] ?></span>
            </div>
        <?php } ?>
    </div>

    <!-- System Info -->
    <div class="bg-white p-6 rounded-xl border shadow-sm lg:col-span-2">
        <h2 class="font-bold mb-4">System Info</h2>

        <div class="space-y-3 text-sm">

            <div class="flex justify-between">
                <span>Total Kelas</span>
                <b><?= $total_kelas ?></b>
            </div>

            <div class="flex justify-between">
                <span>Status Sistem</span>
                <span class="text-green-600 font-bold">AKTIF</span>
            </div>

            <div class="flex justify-between">
                <span>Jam Server</span>
                <b><?= date('H:i:s') ?></b>
            </div>

        </div>
    </div>

</div>

<!-- ===================== CHART JS ===================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Hadir',
                data: <?= json_encode($data_hadir) ?>,
                borderColor: 'green',
                tension: 0.4
            },
            {
                label: 'Terlambat',
                data: <?= json_encode($data_terlambat) ?>,
                borderColor: 'orange',
                tension: 0.4
            },
            {
                label: 'Alpha',
                data: <?= json_encode($data_alpha) ?>,
                borderColor: 'red',
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        }
    }
});
</script>

<?php include '../layout/footer.php'; ?>