<?php
include '../layout/header.php';
include '../config/koneksi.php';

// ===============================
// AMBIL ID KELAS WALI KELAS LOGIN
// ===============================
$user_id = $_SESSION['user_id'];

$getKelas = mysqli_query($conn, "
    SELECT id_kelas 
    FROM wali_kelas 
    WHERE user_id = '$user_id'
");

$dataKelas = mysqli_fetch_assoc($getKelas);
$id_kelas = $dataKelas['id_kelas'] ?? 0;

// ===============================
// AMBIL DATA SISWA + KELAS
// ===============================
$querySiswa = mysqli_query($conn, "
    SELECT s.*
    FROM siswa s
    WHERE s.id_kelas = '$id_kelas'
    ORDER BY s.nama ASC
");

// ===============================
// BULAN SAAT INI
// ===============================
$bulan = date('m');
$tahun = date('Y');
?>

<!-- Page Header -->
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Siswa Kelasku</h1>
            <span class="bg-blue-100 text-blue-800 text-sm font-bold px-3 py-1 rounded-lg border border-blue-200">
                X RPL 1
            </span>
        </div>
        <p class="text-gray-500 text-sm mt-2">Daftar siswa di kelas Anda beserta pantauan singkat kehadiran bulan ini.</p>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex items-center gap-2">
        <a href="cetak_siswa_kelas.php" target="_blank"
        class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-print"></i>
            <span class="hidden sm:inline">Cetak Data Kelas</span>
        </a>
    </div>
</div>

<!-- Main Content / Table Card -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Table Toolbar (Search) -->
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Search -->
        <div class="relative w-full sm:w-80">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </div>
            <input type="text" class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Cari Nama atau NISN Siswa...">
        </div>

        <!-- Filter Info -->
        <div class="text-sm text-gray-500 flex items-center gap-2">
            <i class="fa-solid fa-users text-blue-500"></i> Total: <strong class="text-gray-800">36 Siswa</strong>
        </div>
    </div>

    <!-- Table Responsive Wrapper -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold w-12 text-center">No</th>
                    <th class="px-6 py-4 font-semibold">Profil Siswa</th>
                    <th class="px-6 py-4 font-semibold">NISN</th>
                    <th class="px-6 py-4 font-semibold">Jenis Kelamin</th>
                    <th class="px-6 py-4 font-semibold text-center">Statistik Bulan Ini</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">

            <?php 
            $no = 1;
            while($siswa = mysqli_fetch_assoc($querySiswa)) {

                $id_siswa = $siswa['id'];

                // ===========================
                // HITUNG ABSENSI
                // ===========================
                $hadir = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) as total 
                    FROM absensi 
                    WHERE id_siswa='$id_siswa' 
                    AND status='hadir'
                    AND MONTH(tanggal)='$bulan'
                    AND YEAR(tanggal)='$tahun'
                "))['total'];

                $terlambat = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) as total 
                    FROM absensi 
                    WHERE id_siswa='$id_siswa' 
                    AND status='terlambat'
                    AND MONTH(tanggal)='$bulan'
                    AND YEAR(tanggal)='$tahun'
                "))['total'];

                $izin = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) as total 
                    FROM izin 
                    WHERE id_siswa='$id_siswa'
                    AND status='diterima'
                    AND jenis='izin'
                    AND MONTH(tanggal)='$bulan'
                    AND YEAR(tanggal)='$tahun'
                "))['total'];

                $sakit = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) as total 
                    FROM izin 
                    WHERE id_siswa='$id_siswa'
                    AND status='diterima'
                    AND jenis='sakit'
                    AND MONTH(tanggal)='$bulan'
                    AND YEAR(tanggal)='$tahun'
                "))['total'];

                // Alpha (perkiraan sederhana)
                $alpha = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) as total 
                    FROM absensi 
                    WHERE id_siswa='$id_siswa'
                    AND status='alpha'
                    AND MONTH(tanggal)='$bulan'
                    AND YEAR(tanggal)='$tahun'
                "))['total'];

            ?>
            <tr class="hover:bg-blue-50/50 transition-colors group">
                <td class="px-6 py-4 text-center"><?= $no++ ?></td>

                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($siswa['nama']) ?></p>
                            <p class="text-[11px] text-gray-500 mt-0.5">Siswa Aktif</p>
                        </div>
                    </div>
                </td>

                <td class="px-6 py-4 font-medium text-gray-600">
                    <?= $siswa['nisn'] ?>
                </td>

                <td class="px-6 py-4">
                    Laki-laki
                </td>

                <!-- STATISTIK -->
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center gap-1.5">

                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">
                            <?= $hadir ?> H
                        </span>

                        <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-1 rounded">
                            <?= $terlambat ?> T
                        </span>

                        <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-1 rounded">
                            <?= $izin + $sakit ?> I
                        </span>

                        <span class="<?= $alpha > 3 ? 'bg-red-500 text-white animate-pulse' : 'bg-gray-100 text-gray-500' ?> text-xs font-bold px-2 py-1 rounded">
                            <?= $alpha ?> A
                        </span>

                    </div>
                </td>

                <td class="px-6 py-4 text-center">
                    <button 
                        class="openModal bg-white border border-gray-200 hover:bg-blue-50 text-gray-600 px-3 py-1.5 rounded-lg text-xs font-medium flex items-center gap-2 mx-auto"
                        data-nama="<?= htmlspecialchars($siswa['nama']) ?>"
                        data-nisn="<?= $siswa['nisn'] ?>"
                        data-hadir="<?= $hadir ?>"
                        data-terlambat="<?= $terlambat ?>"
                        data-izin="<?= $izin ?>"
                        data-sakit="<?= $sakit ?>"
                        data-alpha="<?= $alpha ?>"
                    >
                        <i class="fa-solid fa-chart-pie"></i> Detail
                    </button>
                </td>
            </tr>

            <?php } ?>

            </tbody>
        </table>
    </div>
</div>

<!-- MODAL DETAIL SISWA -->
<div id="modalDetail" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

        <!-- Close -->
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <h2 class="text-lg font-bold text-gray-800 mb-4">Detail Siswa</h2>

        <div class="space-y-2 text-sm text-gray-700">

            <p><span class="font-semibold">Nama:</span> <span id="d_nama"></span></p>
            <p><span class="font-semibold">NISN:</span> <span id="d_nisn"></span></p>

            <hr class="my-3">

            <div class="grid grid-cols-2 gap-3">

                <div class="bg-green-50 p-3 rounded-lg text-center">
                    <p class="text-green-700 font-bold text-lg" id="d_hadir">0</p>
                    <p class="text-xs text-gray-500">Hadir</p>
                </div>

                <div class="bg-orange-50 p-3 rounded-lg text-center">
                    <p class="text-orange-700 font-bold text-lg" id="d_terlambat">0</p>
                    <p class="text-xs text-gray-500">Terlambat</p>
                </div>

                <div class="bg-purple-50 p-3 rounded-lg text-center">
                    <p class="text-purple-700 font-bold text-lg" id="d_izin">0</p>
                    <p class="text-xs text-gray-500">Izin</p>
                </div>

                <div class="bg-red-50 p-3 rounded-lg text-center">
                    <p class="text-red-700 font-bold text-lg" id="d_alpha">0</p>
                    <p class="text-xs text-gray-500">Alpha</p>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
const modal = document.getElementById('modalDetail');

document.querySelectorAll('.openModal').forEach(btn => {
    btn.addEventListener('click', function () {

        document.getElementById('d_nama').innerText = this.dataset.nama;
        document.getElementById('d_nisn').innerText = this.dataset.nisn;
        document.getElementById('d_hadir').innerText = this.dataset.hadir;
        document.getElementById('d_terlambat').innerText = this.dataset.terlambat;
        document.getElementById('d_izin').innerText = this.dataset.izin;
        document.getElementById('d_alpha').innerText = this.dataset.alpha;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });
});

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// klik background untuk close
modal.addEventListener('click', function(e){
    if(e.target === modal){
        closeModal();
    }
});
</script>

<?php include '../layout/footer.php'; ?>