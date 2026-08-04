<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

// =====================
// AMBIL DATA SISWA
// =====================
$siswaQuery = mysqli_query($conn, "
    SELECT s.*, k.nama_kelas 
    FROM siswa s
    LEFT JOIN kelas k ON s.id_kelas = k.id
    WHERE s.user_id = '$user_id'
    LIMIT 1
");

$siswa = mysqli_fetch_assoc($siswaQuery);

if (!$siswa) {
    die("Data siswa tidak ditemukan");
}

$nama   = $siswa['nama'];
$nisn   = $siswa['nisn'];
$kelas  = $siswa['nama_kelas'] ?? '-';

// =====================
// QR VALUE (yang discan)
// =====================
$qrData = $siswa['qr_code'];

$qrUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrData);

$qrBig  = "https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=" . urlencode($qrData);
?>

<!-- ===================== HEADER ===================== -->
<div class="mb-8 max-w-3xl mx-auto text-center sm:text-left">
    <h1 class="text-2xl font-bold text-gray-800">QR Code Saya</h1>
    <p class="text-gray-500 text-sm mt-1">
        Gunakan QR Code ini untuk absensi di sekolah.
    </p>
</div>

<!-- ===================== CARD ===================== -->
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-center relative">
            <h2 class="text-white text-xl font-bold uppercase">Kartu Absensi Digital</h2>
            <p class="text-blue-200 text-xs mt-1">Sistem QR Code Sekolah</p>
        </div>

        <!-- BODY -->
        <div class="p-8 flex flex-col items-center">

            <!-- QR -->
            <div class="bg-white p-4 rounded-xl shadow mb-6 relative group">

                <img src="<?= $qrUrl ?>" 
                     class="w-48 h-48 object-contain"
                     alt="QR Code">
                <p class="mt-3 text-xs text-gray-500 font-mono">
                    <?= htmlspecialchars($qrData) ?>
                </p>

                <button onclick="openModal()" 
                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition">
                    <div class="text-center">
                        <i class="fa-solid fa-expand text-3xl"></i>
                        <p class="text-sm">Perbesar</p>
                    </div>
                </button>

            </div>

            <!-- INFO SISWA -->
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-800">
                    <?= htmlspecialchars($nama) ?>
                </h3>

                <p class="text-sm text-gray-500">
                    NISN. <?= htmlspecialchars($nisn) ?>
                </p>

                <div class="mt-2 inline-block bg-blue-50 text-blue-700 px-4 py-1 rounded-full text-sm font-bold border">
                    <?= htmlspecialchars($kelas) ?>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3 w-full mt-8">

                <a href="<?= $qrBig ?>" 
                   target="_blank"
                   download
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm font-medium text-center">
                    <i class="fa-solid fa-download"></i> Unduh QR
                </a>

                <button onclick="openModal()" 
                        class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl text-sm font-medium">
                    <i class="fa-solid fa-expand"></i> Fullscreen
                </button>

            </div>

        </div>
    </div>

</div>

<!-- ===================== MODAL ===================== -->
<div id="qrModal" class="fixed inset-0 hidden items-center justify-center bg-black/90 z-50">

    <div class="bg-white p-8 rounded-2xl text-center relative">

        <button onclick="closeModal()" 
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-2"><?= htmlspecialchars($nama) ?></h2>
        <p class="text-gray-500 mb-4"><?= htmlspecialchars($kelas) ?></p>

        <img src="<?= $qrBig ?>" class="w-72 h-72">

    </div>

</div>

<!-- ===================== SCRIPT ===================== -->
<script>
function openModal() {
    document.getElementById('qrModal').classList.remove('hidden');
    document.getElementById('qrModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('qrModal').classList.add('hidden');
}
</script>

<?php include '../layout/footer.php'; ?>