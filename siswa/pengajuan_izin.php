<?php 
include '../layout/header.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// ======================
// AMBIL DATA SISWA
// ======================
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM siswa WHERE user_id='$user_id'
"));

$id_siswa = $siswa['id'];

// ======================
// PROSES SUBMIT
// ======================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $jenis = $_POST['jenis_izin'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];
    $alasan = $_POST['alasan'];

    $lampiran = NULL;

    if (!empty($_FILES['file_surat']['name'])) {
        $file = time() . "_" . $_FILES['file_surat']['name'];
        move_uploaded_file($_FILES['file_surat']['tmp_name'], "../uploads/" . $file);
        $lampiran = $file;
    }

    mysqli_query($conn, "
        INSERT INTO izin 
        (id_siswa, tanggal, sampai, jenis, keterangan, lampiran, status)
        VALUES 
        ('$id_siswa', '$tgl_mulai', '$tgl_selesai', '$jenis', '$alasan', '$lampiran', 'pending')
    ");

    echo "<script>alert('Pengajuan berhasil dikirim'); window.location='';</script>";
}

// ======================
// RIWAYAT IZIN SISWA
// ======================
$riwayat = mysqli_query($conn, "
    SELECT * FROM izin 
    WHERE id_siswa='$id_siswa'
    ORDER BY created_at DESC
");
?>

<!-- ====================== -->
<!-- HEADER -->
<!-- ====================== -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Pengajuan Izin & Sakit</h1>
    <p class="text-gray-500 text-sm mt-1">
        Kirimkan surat izin atau keterangan sakit Anda kepada Wali Kelas di sini.
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

<!-- ====================== -->
<!-- FORM -->
<!-- ====================== -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-1 sticky top-6">

<form action="" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4">

    <select name="jenis_izin" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="sakit">Sakit</option>
        <option value="izin">Izin</option>
    </select>

    <input type="date" name="tgl_mulai" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg" required>
    <input type="date" name="tgl_selesai" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg" required>

    <textarea name="alasan" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg" required></textarea>

    <input type="file" name="file_surat" class="w-full">

    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg">
        Kirim Pengajuan
    </button>

</form>
</div>

<!-- ====================== -->
<!-- RIWAYAT -->
<!-- ====================== -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 lg:col-span-2 overflow-hidden">

<div class="p-5 border-b border-gray-100 bg-gray-50/50">
    <h2 class="text-lg font-bold text-gray-800">Riwayat Pengajuan Saya</h2>
</div>

<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">

<thead>
<tr class="text-xs uppercase text-gray-500 border-b">
    <th class="px-5 py-4">Tanggal</th>
    <th class="px-5 py-4">Jenis</th>
    <th class="px-5 py-4">Keterangan</th>
    <th class="px-5 py-4 text-center">Status</th>
</tr>
</thead>

<tbody>

<?php while($r = mysqli_fetch_assoc($riwayat)) { ?>

<tr class="border-b hover:bg-gray-50">

    <td class="px-5 py-4">
        <?= date('d M Y', strtotime($r['tanggal'])) ?>
        <div class="text-[10px] text-gray-400">
            <?= date('H:i', strtotime($r['created_at'])) ?>
        </div>
    </td>

    <td class="px-5 py-4">
        <span class="text-xs font-bold px-2 py-1 rounded bg-purple-100 text-purple-700">
            <?= strtoupper($r['jenis']) ?>
        </span>
        <div class="text-xs text-gray-600">
            <?= $r['tanggal'] ?> - <?= $r['sampai'] ?>
        </div>
    </td>

    <td class="px-5 py-4 text-xs text-gray-600">
        <?= $r['keterangan'] ?>

        <?php if ($r['lampiran']) { ?>
            <div class="text-blue-600 text-[10px] mt-1">
                📎 <?= $r['lampiran'] ?>
            </div>
        <?php } ?>
    </td>

    <td class="px-5 py-4 text-center">

        <?php if ($r['status'] == 'pending') { ?>
            <span class="text-yellow-600 bg-yellow-100 px-2 py-1 text-xs rounded">PENDING</span>

        <?php } elseif ($r['status'] == 'diterima') { ?>
            <span class="text-green-600 bg-green-100 px-2 py-1 text-xs rounded">DISETUJUI</span>

        <?php } else { ?>
            <span class="text-red-600 bg-red-100 px-2 py-1 text-xs rounded">DITOLAK</span>
        <?php } ?>

    </td>

</tr>

<?php } ?>

</tbody>

</table>
</div>

</div>

</div>

<?php include '../layout/footer.php'; ?>