<?php

include '../layout/header.php';
include '../config/koneksi.php';

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$where = "WHERE 1=1";

if(isset($_GET['start_date']) && $_GET['start_date'] != '') {

    $start_date = $_GET['start_date'];

    $where .= " AND absensi.tanggal >= '$start_date'";
}

if(isset($_GET['end_date']) && $_GET['end_date'] != '') {

    $end_date = $_GET['end_date'];

    $where .= " AND absensi.tanggal <= '$end_date'";
}

if(isset($_GET['kelas']) && $_GET['kelas'] != '') {

    $kelas = $_GET['kelas'];

    $where .= " AND siswa.id_kelas = '$kelas'";
}

if(isset($_GET['status']) && $_GET['status'] != '') {

    $status = $_GET['status'];

    $where .= " AND absensi.status = '$status'";
}

/*
|--------------------------------------------------------------------------
| DATA KELAS
|--------------------------------------------------------------------------
*/

$data_kelas = mysqli_query($conn, "
    SELECT *
    FROM kelas
    ORDER BY nama_kelas ASC
");

/*
|--------------------------------------------------------------------------
| DATA ABSENSI
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "

    SELECT

        absensi.*,
        siswa.nama,
        siswa.nisn,
        kelas.nama_kelas

    FROM absensi

    LEFT JOIN siswa
        ON siswa.id = absensi.id_siswa

    LEFT JOIN kelas
        ON kelas.id = siswa.id_kelas

    $where

    ORDER BY absensi.tanggal DESC,
    absensi.id DESC

");

?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Rekapan Absensi
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            Pantau dan unduh laporan kehadiran siswa secara menyeluruh.
        </p>

    </div>

    <div class="flex items-center gap-2">

        <a href="export_rekap_absensi.php?<?= http_build_query($_GET); ?>"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-file-excel"></i>

            <span class="hidden sm:inline">
                Export Excel
            </span>

        </a>

    </div>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-5 border-b border-gray-100 bg-gray-50/50">

        <form action="" method="GET"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">

            <div>

                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="<?= $_GET['start_date'] ?? '' ?>"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <div>

                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Tanggal Selesai
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="<?= $_GET['end_date'] ?? '' ?>"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <div>

                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Kelas
                </label>

                <select
                    name="kelas"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">

                    <option value="">
                        Semua Kelas
                    </option>

                    <?php while($kelas = mysqli_fetch_assoc($data_kelas)) : ?>

                        <option
                            value="<?= $kelas['id']; ?>"
                            <?= (isset($_GET['kelas']) && $_GET['kelas'] == $kelas['id']) ? 'selected' : ''; ?>>

                            <?= $kelas['nama_kelas']; ?>

                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div>

                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Status Kehadiran
                </label>

                <select
                    name="status"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="hadir">
                        Hadir
                    </option>

                    <option value="terlambat">
                        Terlambat
                    </option>

                    <option value="izin">
                        Izin
                    </option>

                    <option value="alpha">
                        Alpha
                    </option>

                </select>

            </div>

            <div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center justify-center gap-2">

                    <i class="fa-solid fa-filter"></i>

                    Terapkan

                </button>

            </div>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead>

                <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">

                    <th class="px-6 py-4 font-semibold w-12 text-center">
                        No
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Tanggal
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Siswa
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Kelas
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Waktu Masuk
                    </th>

                    <th class="px-6 py-4 font-semibold text-center">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">

                <?php

                $no = 1;

                while($data = mysqli_fetch_assoc($query)) :

                ?>

                <tr class="hover:bg-blue-50/50 transition-colors">

                    <td class="px-6 py-4 text-center">
                        <?= $no++; ?>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        <span class="font-medium text-gray-800">

                            <?= date('d M Y', strtotime($data['tanggal'])); ?>

                        </span>

                    </td>

                    <td class="px-6 py-4">

                        <div class="font-medium text-gray-800">

                            <?= $data['nama']; ?>

                        </div>

                        <div class="text-xs text-gray-500">

                            NISN.
                            <?= $data['nisn']; ?>

                        </div>

                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        <?= $data['nama_kelas']; ?>

                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        <span class="font-medium text-gray-800">

                            <?= substr($data['jam_masuk'],0,5); ?> WIB

                        </span>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <?php if($data['status'] == 'hadir') : ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-green-100 text-green-700 border border-green-200">

                                HADIR

                            </span>

                        <?php elseif($data['status'] == 'terlambat') : ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">

                                TERLAMBAT

                            </span>

                        <?php elseif($data['status'] == 'izin') : ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">

                                IZIN

                            </span>

                        <?php else : ?>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700 border border-red-200">

                                ALPHA

                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layout/footer.php'; ?>