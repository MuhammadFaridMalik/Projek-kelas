<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// ===============================
// AMBIL KELAS WALI KELAS
// ===============================
$getKelas = mysqli_query($conn, "
    SELECT id_kelas 
    FROM wali_kelas 
    WHERE user_id = '$user_id'
");
$dataKelas = mysqli_fetch_assoc($getKelas);
$id_kelas = $dataKelas['id_kelas'] ?? 0;


// ===============================
// FILTER
// ===============================
$search = $_GET['search'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$status = $_GET['status'] ?? '';

// ===============================
// QUERY ABSENSI DINAMIS
// ===============================
$query = "
SELECT 
    a.*,
    s.nama,
    s.nisn,
    s.id as id_siswa
FROM absensi a
JOIN siswa s ON s.id = a.id_siswa
WHERE s.id_kelas = '$id_kelas'
";

if (!empty($search)) {
    $query .= " AND (s.nama LIKE '%$search%' OR s.nisn LIKE '%$search%')";
}

if (!empty($start_date) && !empty($end_date)) {
    $query .= " AND a.tanggal BETWEEN '$start_date' AND '$end_date'";
}

if (!empty($status)) {
    $query .= " AND a.status = '$status'";
}

$query .= " ORDER BY a.tanggal DESC";

$result = mysqli_query($conn, $query);
?>

<!-- Page Header -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Rekapan Absensi Kelas</h1>
            <span class="bg-blue-100 text-blue-800 text-sm font-bold px-3 py-1 rounded-lg border border-blue-200">
                X RPL 1
            </span>
        </div>
        <p class="text-gray-500 text-sm mt-2">Pantau dan unduh laporan histori kehadiran khusus untuk anak didik Anda.</p>
    </div>
    
    <!-- Action Buttons (Export) -->
    <div class="flex items-center gap-2">
        <a href="export_absensi.php?
        search=<?= urlencode($search) ?>
        &start_date=<?= $start_date ?>
        &end_date=<?= $end_date ?>
        &status=<?= $status ?>
        &id_kelas=<?= $id_kelas ?>"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-file-excel"></i>
            <span class="hidden sm:inline">Export Excel</span>

        </a>
    </div>
</div>

<!-- Main Content / Table Card -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Filter Section -->
    <div class="p-5 border-b border-gray-100 bg-gray-50/50">
        <form action="" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            
            <!-- Pencarian Nama/NISN -->
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Cari Siswa</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </div>
                    <input type="text" name="search" class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white" placeholder="Nama atau NISN...">
                </div>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
            </div>

            <!-- Filter Tanggal Selesai -->
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
            </div>

            <!-- Filter Status & Tombol (Digabung 1 Kolom via Flex) -->
            <div class="flex items-end gap-2">
                <div class="flex-grow">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="hadir">Hadir</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="izin">Izin / Sakit</option>
                        <option value="alpha">Alpha</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center justify-center gap-2 h-[38px]" title="Terapkan Filter">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
            
        </form>
    </div>

    <!-- Table Responsive Wrapper -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold w-12 text-center">No</th>
                    <th class="px-6 py-4 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 font-semibold">Siswa</th>
                    <th class="px-6 py-4 font-semibold">Waktu Scan</th>
                    <th class="px-6 py-4 font-semibold text-center">Status Kehadiran</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">

            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr class="hover:bg-blue-50/50 transition-colors group">

                <td class="px-6 py-4 text-center"><?= $no++ ?></td>

                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-medium text-gray-800">
                        <?= date('d M Y', strtotime($row['tanggal'])) ?>
                    </span>
                </td>

                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div>
                            <p class="font-bold text-gray-800"><?= $row['nama'] ?></p>
                            <p class="text-[11px] text-gray-500">NISN. <?= $row['nisn'] ?></p>
                        </div>
                    </div>
                </td>

                <td class="px-6 py-4 whitespace-nowrap">
                    <?php if($row['jam_masuk']) { ?>
                        <span class="font-medium text-gray-800">
                            <?= date('H:i', strtotime($row['jam_masuk'])) ?> WIB
                        </span>
                    <?php } else { ?>
                        <span class="text-gray-400 italic">- Tidak Scan -</span>
                    <?php } ?>
                </td>

                <td class="px-6 py-4 text-center">

                    <?php 
                    $status = strtoupper($row['status']);

                    if($row['status'] == 'hadir') {
                        $class = "bg-green-100 text-green-700 border-green-200";
                    } elseif($row['status'] == 'terlambat') {
                        $class = "bg-orange-100 text-orange-700 border-orange-200";
                    } elseif($row['status'] == 'izin') {
                        $class = "bg-blue-100 text-blue-700 border-blue-200";
                    } else {
                        $class = "bg-red-100 text-red-700 border-red-200";
                    }
                    ?>

                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold border <?= $class ?>">
                        <?= strtoupper($row['status']) ?>
                    </span>

                </td>

                <td class="px-6 py-4 text-center">
                <button 
                    class="openChart w-8 h-8 rounded text-gray-400 hover:text-blue-600 hover:bg-blue-50 inline-flex items-center justify-center"
                    data-nama="<?= $row['nama'] ?>"
                    data-hadir="<?= $hadir ?? 0 ?>"
                    data-terlambat="<?= $terlambat ?? 0 ?>"
                    data-izin="<?= $izin ?? 0 ?>"
                    data-alpha="<?= $alpha ?? 0 ?>"
                >
                    <i class="fa-solid fa-chart-line"></i>
                </button>
                </td>

            </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>
</div>

<div id="chartModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

        <button onclick="closeChart()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <h2 class="text-lg font-bold text-gray-800 mb-4" id="chartTitle"></h2>

        <canvas id="absensiChart"></canvas>

    </div>
</div>

<script>
let chartInstance;

const chartModal = document.getElementById('chartModal');

document.querySelectorAll('.openChart').forEach(btn => {
    btn.addEventListener('click', function () {

        const nama = this.dataset.nama;
        const hadir = parseInt(this.dataset.hadir);
        const terlambat = parseInt(this.dataset.terlambat);
        const izin = parseInt(this.dataset.izin);
        const alpha = parseInt(this.dataset.alpha);

        document.getElementById('chartTitle').innerText = "Statistik: " + nama;

        chartModal.classList.remove('hidden');
        chartModal.classList.add('flex');

        const ctx = document.getElementById('absensiChart').getContext('2d');

        if (chartInstance) chartInstance.destroy();

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Hadir', 'Terlambat', 'Izin', 'Alpha'],
                datasets: [{
                    label: 'Jumlah Kehadiran',
                    data: [hadir, terlambat, izin, alpha],
                    backgroundColor: [
                        '#22c55e',
                        '#f97316',
                        '#3b82f6',
                        '#ef4444'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
});

function closeChart() {
    chartModal.classList.add('hidden');
    chartModal.classList.remove('flex');
}

// klik background close
chartModal.addEventListener('click', function(e){
    if(e.target === chartModal){
        closeChart();
    }
});
</script>

<?php include '../layout/footer.php'; ?>