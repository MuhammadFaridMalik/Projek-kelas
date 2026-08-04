<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// ===============================
// AMBIL KELAS WALI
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
$status = $_GET['status'] ?? 'pending';

// ===============================
// QUERY IZIN
// ===============================
$query = "
SELECT i.*, s.nama, s.nisn
FROM izin i
JOIN siswa s ON s.id = i.id_siswa
WHERE s.id_kelas = '$id_kelas'
";

if (!empty($search)) {
    $query .= " AND (s.nama LIKE '%$search%' OR s.nisn LIKE '%$search%')";
}

if (!empty($status)) {
    $query .= " AND i.status = '$status'";
}

$query .= " ORDER BY i.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<!-- Page Header -->
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Validasi Izin & Sakit</h1>
            <span class="bg-blue-100 text-blue-800 text-sm font-bold px-3 py-1 rounded-lg border border-blue-200">
                X RPL 1
            </span>
        </div>
        <p class="text-gray-500 text-sm mt-2">Periksa pengajuan izin anak didik Anda dan berikan persetujuan.</p>
    </div>
    
    <!-- Info Badge -->
    <div class="flex items-center gap-2">
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-2 rounded-lg text-sm font-medium shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-bell text-yellow-500 animate-pulse"></i>
            <span>2 Menunggu Validasi</span>
        </div>
    </div>
</div>

<!-- Main Content / Table Card -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Table Toolbar (Search & Filter) -->
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gray-50/50">
        <!-- Search -->
        <div class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </div>
            <input type="text" class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white" placeholder="Cari Nama Siswa...">
        </div>

        <!-- Filter Status -->
        <div class="w-full sm:w-48">
            <select class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white cursor-pointer">
                <option value="">Semua Status</option>
                <option value="pending" selected>Menunggu Validasi</option>
                <option value="diterima">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>
    </div>

    <!-- Table Responsive Wrapper -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold w-12 text-center">No</th>
                    <th class="px-6 py-4 font-semibold">Tanggal Diajukan</th>
                    <th class="px-6 py-4 font-semibold">Profil Siswa</th>
                    <th class="px-6 py-4 font-semibold">Keterangan & Alasan</th>
                    <th class="px-6 py-4 font-semibold text-center">Lampiran</th>
                    <th class="px-6 py-4 font-semibold text-center w-48">Aksi / Status</th>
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
                <div class="font-medium text-gray-800">
                    <?= date('d M Y', strtotime($row['created_at'])) ?>
                </div>
                <div class="text-[11px] text-gray-500">
                    <?= date('H:i', strtotime($row['created_at'])) ?> WIB
                </div>
            </td>

            <td class="px-6 py-4">
                <div class="flex items-center gap-3">

                    <div>
                        <p class="font-bold text-gray-800"><?= $row['nama'] ?></p>
                        <p class="text-[11px] text-gray-500">NISN. <?= $row['nisn'] ?></p>
                    </div>
                </div>
            </td>

            <td class="px-6 py-4 min-w-[250px]">

                <?php 
                $jenis = strtoupper($row['jenis']);
                $badgeColor = $row['jenis'] == 'sakit' 
                    ? "bg-blue-100 text-blue-700 border-blue-200"
                    : "bg-purple-100 text-purple-700 border-purple-200";
                ?>

                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold <?= $badgeColor ?> mb-1 border">
                    <?= $jenis ?>
                </span>

                <p class="text-xs text-gray-600">
                    <?= $row['keterangan'] ?>
                </p>
            </td>

            <td class="px-6 py-4 text-center">
                <?php if ($row['lampiran']) { ?>
                    <a href="../uploads/izin<?= $row['lampiran'] ?>" target="_blank"
                    class="text-blue-600 hover:text-white hover:bg-blue-600 bg-blue-50 border border-blue-200 p-2 rounded-lg inline-flex items-center justify-center">
                        <i class="fa-solid fa-file-image"></i>
                    </a>
                <?php } else { ?>
                    <span class="text-gray-300 text-xs italic">-</span>
                <?php } ?>
            </td>

            <td class="px-6 py-4">

                <?php if ($row['status'] == 'pending') { ?>

                    <div class="flex items-center justify-center gap-2">

                        <a href="proses_izin.php?id=<?= $row['id'] ?>&status=diterima"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white text-xs py-1.5 px-2 rounded flex items-center justify-center gap-1">
                            <i class="fa-solid fa-check"></i> Setujui
                        </a>

                        <a href="proses_izin.php?id=<?= $row['id'] ?>&status=ditolak"
                        class="flex-1 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-xs py-1.5 px-2 rounded flex items-center justify-center gap-1">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </a>

                    </div>

                <?php } elseif ($row['status'] == 'diterima') { ?>

                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded text-xs font-bold bg-green-100 text-green-700 border border-green-200 w-full justify-center">
                        <i class="fa-solid fa-check-double"></i> DISETUJUI
                    </span>

                <?php } else { ?>

                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded text-xs font-bold bg-red-100 text-red-700 border border-red-200 w-full justify-center">
                        <i class="fa-solid fa-xmark"></i> DITOLAK
                    </span>

                <?php } ?>

            </td>

        </tr>
        <?php } ?>

        </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>