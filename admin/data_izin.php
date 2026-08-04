<?php

include '../layout/header.php';
include '../config/koneksi.php';

/*
|--------------------------------------------------------------------------
| PROSES TAMBAH IZIN
|--------------------------------------------------------------------------
*/

if (isset($_POST['tambah'])) {

    $id_siswa   = $_POST['id_siswa'];
    $tanggal    = $_POST['tanggal'];
    $sampai     = $_POST['sampai'];
    $jenis      = $_POST['jenis'];
    $keterangan = htmlspecialchars($_POST['keterangan']);

    $lampiran = '';

    if ($_FILES['lampiran']['name'] != '') {

        $nama_file  = time() . '_' . $_FILES['lampiran']['name'];
        $tmp        = $_FILES['lampiran']['tmp_name'];

        move_uploaded_file($tmp, '../uploads/izin/' . $nama_file);

        $lampiran = $nama_file;
    }

    if (
        empty($id_siswa) ||
        empty($tanggal) ||
        empty($sampai) ||
        empty($jenis) ||
        empty($keterangan)
    ) {

        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Form Kosong',
                text: 'Semua field wajib diisi',
                confirmButtonColor: '#2563eb'
            });
        </script>
        ";

    } else {

        mysqli_query($conn, "
            INSERT INTO izin(
                id_siswa,
                tanggal,
                sampai,
                jenis,
                keterangan,
                lampiran,
                status
            )
            VALUES(
                '$id_siswa',
                '$tanggal',
                '$sampai',
                '$jenis',
                '$keterangan',
                '$lampiran',
                'pending'
            )
        ");

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data izin berhasil ditambahkan',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location='data_izin.php';
            });
        </script>
        ";
    }
}

/*
|--------------------------------------------------------------------------
| VALIDASI IZIN
|--------------------------------------------------------------------------
*/

if (isset($_GET['setujui'])) {

    $id = $_GET['setujui'];

    mysqli_query($conn, "
        UPDATE izin
        SET status='diterima'
        WHERE id='$id'
    ");

    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Izin berhasil disetujui',
            confirmButtonColor: '#2563eb'
        }).then(() => {
            window.location='data_izin.php';
        });
    </script>
    ";
}

if (isset($_GET['tolak'])) {

    $id = $_GET['tolak'];

    mysqli_query($conn, "
        UPDATE izin
        SET status='ditolak'
        WHERE id='$id'
    ");

    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Izin berhasil ditolak',
            confirmButtonColor: '#2563eb'
        }).then(() => {
            window.location='data_izin.php';
        });
    </script>
    ";
}

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$where = "WHERE 1=1";

if (!empty($_GET['kelas'])) {
    $kelas = $_GET['kelas'];
    $where .= " AND siswa.id_kelas='$kelas'";
}

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where .= " AND izin.status='$status'";
}

if (!empty($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $where .= " AND siswa.nama LIKE '%$keyword%'";
}

/*
|--------------------------------------------------------------------------
| QUERY DATA
|--------------------------------------------------------------------------
*/

$data = mysqli_query($conn, "
    SELECT
        izin.*,
        siswa.nama AS nama_siswa,
        kelas.nama_kelas
    FROM izin
    JOIN siswa
        ON siswa.id = izin.id_siswa
    LEFT JOIN kelas
        ON kelas.id = siswa.id_kelas
    $where
    ORDER BY izin.id DESC
");

$kelas = mysqli_query($conn, "
    SELECT * FROM kelas
    ORDER BY nama_kelas ASC
");

$siswa = mysqli_query($conn, "
    SELECT siswa.*, kelas.nama_kelas
    FROM siswa
    LEFT JOIN kelas
        ON kelas.id = siswa.id_kelas
    ORDER BY siswa.nama ASC
");

?>

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Izin Siswa</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola dan pantau pengajuan surat izin atau sakit siswa.</p>
    </div>

    <div class="flex items-center gap-2">
        <button onclick="openModalTambah()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span class="hidden sm:inline">Input Izin Manual</span>
        </button>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gray-50/50">

        <form method="GET" class="flex flex-col sm:flex-row gap-3 w-full">

            <div class="relative w-full sm:w-72">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>

                <input
                    type="text"
                    name="keyword"
                    value="<?= @$_GET['keyword']; ?>"
                    class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Cari Nama Siswa..."
                >
            </div>

            <select name="kelas" class="w-full sm:w-40 border border-gray-200 rounded-lg text-sm px-3 py-2">
                <option value="">Semua Kelas</option>

                <?php while($k = mysqli_fetch_assoc($kelas)) { ?>

                    <option value="<?= $k['id']; ?>">
                        <?= $k['nama_kelas']; ?>
                    </option>

                <?php } ?>
            </select>

            <select name="status" class="w-full sm:w-40 border border-gray-200 rounded-lg text-sm px-3 py-2">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu Validasi</option>
                <option value="diterima">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-lg text-sm">
                Filter
            </button>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead>
                <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold w-12 text-center">No</th>
                    <th class="px-6 py-4 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 font-semibold">Siswa</th>
                    <th class="px-6 py-4 font-semibold">Keterangan</th>
                    <th class="px-6 py-4 font-semibold text-center">Lampiran</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">

                <?php
                $no = 1;

                while($d = mysqli_fetch_assoc($data)) {
                ?>

                <tr class="hover:bg-blue-50/50 transition-colors">

                    <td class="px-6 py-4 text-center">
                        <?= $no++; ?>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-800">
                            <?= date('d M Y', strtotime($d['tanggal'])); ?>
                        </div>

                        <div class="text-xs text-gray-500">
                            s/d <?= date('d M Y', strtotime($d['sampai'])); ?>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800">
                            <?= $d['nama_siswa']; ?>
                        </div>

                        <div class="text-xs text-gray-500">
                            <?= $d['nama_kelas']; ?>
                        </div>
                    </td>

                    <td class="px-6 py-4">

                        <?php if($d['jenis'] == 'sakit') { ?>

                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 mb-1">
                                SAKIT
                            </span>

                        <?php } else { ?>

                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700 mb-1">
                                IZIN
                            </span>

                        <?php } ?>

                        <p class="text-xs text-gray-600">
                            <?= $d['keterangan']; ?>
                        </p>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <?php if($d['lampiran'] != '') { ?>

                            <button
                                onclick="openModalLampiran('../uploads/izin/<?= $d['lampiran']; ?>')"
                                class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg inline-flex"
                            >
                                <i class="fa-solid fa-file-image"></i>
                            </button>

                        <?php } else { ?>

                            <span class="text-gray-400">-</span>

                        <?php } ?>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <?php if($d['status'] == 'pending') { ?>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">
                                PENDING
                            </span>

                        <?php } elseif($d['status'] == 'diterima') { ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                DISETUJUI
                            </span>

                        <?php } else { ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                DITOLAK
                            </span>

                        <?php } ?>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <?php if($d['status'] == 'pending') { ?>

                            <div class="flex items-center justify-center gap-2">

                                <a
                                    href="?setujui=<?= $d['id']; ?>"
                                    class="w-8 h-8 rounded text-green-600 hover:bg-green-50 flex items-center justify-center transition-colors"
                                >
                                    <i class="fa-solid fa-check"></i>
                                </a>

                                <a
                                    href="?tolak=<?= $d['id']; ?>"
                                    class="w-8 h-8 rounded text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors"
                                >
                                    <i class="fa-solid fa-xmark"></i>
                                </a>

                            </div>

                        <?php } else { ?>

                            <span class="text-xs text-gray-400">
                                Sudah divalidasi
                            </span>

                        <?php } ?>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>
</div>

<!-- MODAL LAMPIRAN -->

<div id="modalLampiran" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden animate__animated animate__zoomIn">

        <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-4 flex items-center justify-between">

            <h2 class="text-lg font-bold text-white">
                Preview Lampiran
            </h2>

            <button onclick="closeModalLampiran()" class="text-white text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="p-4 bg-gray-100 flex justify-center">

            <img
                id="previewLampiran"
                src=""
                class="max-h-[75vh] rounded-xl shadow-lg object-contain"
            >

        </div>

    </div>

</div>

<!-- MODAL TAMBAH -->

<div id="modalTambah" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden animate__animated animate__fadeInDown">

        <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-white">
                Tambah Data Izin
            </h2>

            <button onclick="closeModalTambah()" class="text-white text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" enctype="multipart/form-data" class="p-6 space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Pilih Siswa
                </label>

                <select
                    name="id_siswa"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">-- Pilih Siswa --</option>

                    <?php while($s = mysqli_fetch_assoc($siswa)) { ?>

                        <option value="<?= $s['id']; ?>">
                            <?= $s['nama']; ?> - <?= $s['nama_kelas']; ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="sampai"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                    >
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Jenis Izin
                </label>

                <select
                    name="jenis"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                >
                    <option value="">-- Pilih Jenis --</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                ></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Upload Lampiran
                </label>

                <input
                    type="file"
                    name="lampiran"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm"
                >
            </div>

            <div class="flex justify-end gap-3 pt-4">

                <button
                    type="button"
                    onclick="closeModalTambah()"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 transition"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="tambah"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium transition"
                >
                    Simpan Data
                </button>

            </div>

        </form>

    </div>

</div>

<script>

function openModalTambah() {
    document.getElementById('modalTambah').classList.remove('hidden');
    document.getElementById('modalTambah').classList.add('flex');
}

function closeModalTambah() {
    document.getElementById('modalTambah').classList.add('hidden');
    document.getElementById('modalTambah').classList.remove('flex');
}

function openModalLampiran(src) {

    document.getElementById('previewLampiran').src = src;

    document.getElementById('modalLampiran').classList.remove('hidden');
    document.getElementById('modalLampiran').classList.add('flex');
}

function closeModalLampiran() {

    document.getElementById('modalLampiran').classList.add('hidden');
    document.getElementById('modalLampiran').classList.remove('flex');
}
</script>

<?php include '../layout/footer.php'; ?>