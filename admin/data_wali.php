<?php

include '../layout/header.php';
include '../config/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

/*
|------------------------------------------------------------------
| IMPORT EXCEL WALI KELAS
|------------------------------------------------------------------
*/

if(isset($_FILES['file_excel'])){

    $file = $_FILES['file_excel']['tmp_name'];

    try{

        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $berhasil = 0;
        $gagal = 0;

        foreach($sheet as $key => $row){

            if($key == 0){
                continue;
            }

            $nip       = trim($row[0]);
            $nama        = trim($row[1]);
            $username   = trim($row[2]);
            $password   = trim($row[3]);
            $no_hp      = trim($row[4]);
            $nama_kelas = trim($row[5]);

            if(
                empty($nama) ||
                empty($nip) ||
                empty($username) ||
                empty($password) ||
                empty($nama_kelas)
            ){
                $gagal++;
                continue;
            }

            $cek_kelas = mysqli_query($conn,"
                SELECT id
                FROM kelas
                WHERE nama_kelas='$nama_kelas'
            ");

            if(mysqli_num_rows($cek_kelas) == 0){
                $gagal++;
                continue;
            }

            $kelas = mysqli_fetch_assoc($cek_kelas);
            $id_kelas = $kelas['id'];

            $cek_username = mysqli_num_rows(mysqli_query($conn,"
                SELECT id
                FROM users
                WHERE username='$username'
            "));

            $cek_nip = mysqli_num_rows(mysqli_query($conn,"
                SELECT id
                FROM wali_kelas
                WHERE nip='$nip'
            "));

            if($cek_username > 0 || $cek_nip > 0){
                $gagal++;
                continue;
            }

            mysqli_query($conn,"
                INSERT INTO users(
                    username,
                    password,
                    role
                ) VALUES(
                    '$username',
                    '".password_hash($password,PASSWORD_DEFAULT)."',
                    'wali_kelas'
                )
            ");

            $user_id = mysqli_insert_id($conn);

            mysqli_query($conn,"
                INSERT INTO wali_kelas(
                    user_id,
                    nama,
                    nip,
                    no_hp,
                    id_kelas
                ) VALUES(
                    '$user_id',
                    '$nama',
                    '$nip',
                    '$no_hp',
                    '$id_kelas'
                )
            ");

            $berhasil++;
        }

        echo "
        <script>
        Swal.fire({
            icon:'success',
            title:'Import Berhasil',
            text:'$berhasil data berhasil diimport, $gagal data gagal'
        }).then(()=>{
            location='data_wali.php';
        });
        </script>";
    }
    catch(Exception $e){

        echo "
        <script>
        Swal.fire({
            icon:'error',
            title:'Import Gagal',
            text:'Format file tidak valid'
        });
        </script>";
    }
}

/*
|--------------------------------------------------------------------------
| TAMBAH WALI KELAS
|--------------------------------------------------------------------------
*/

if (isset($_POST['tambah'])) {

    $nama      = trim(htmlspecialchars($_POST['nama']));
    $nip       = trim(htmlspecialchars($_POST['nip']));
    $username  = trim(htmlspecialchars($_POST['username']));
    $password_input = $_POST['password'];
    $password  = password_hash($password_input, PASSWORD_DEFAULT);
    $no_hp     = trim(htmlspecialchars($_POST['no_hp']));
    $id_kelas  = trim($_POST['id_kelas']);

    if (
        empty($nama) ||
        empty($nip) ||
        empty($username) ||
        empty($password_input) ||
        empty($id_kelas)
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

        // VALIDASI USERNAME
        $cek_username = mysqli_query($conn, "
            SELECT id FROM users
            WHERE username='$username'
        ");

        if (mysqli_num_rows($cek_username) > 0) {

            echo "
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Username Digunakan',
                    text: 'Username sudah dipakai',
                    confirmButtonColor: '#2563eb'
                });
            </script>
            ";

        } else {

            // VALIDASI NIP
            $cek_nip = mysqli_query($conn, "
                SELECT id FROM wali_kelas
                WHERE nip='$nip'
            ");

            if (mysqli_num_rows($cek_nip) > 0) {

                echo "
                <script>
                    Swal.fire({
                        icon: 'warning',
                        title: 'NIP Digunakan',
                        text: 'NIP sudah tersedia',
                        confirmButtonColor: '#2563eb'
                    });
                </script>
                ";

            } else {

                // VALIDASI KELAS
                $cek_kelas = mysqli_query($conn, "
                    SELECT id FROM wali_kelas
                    WHERE id_kelas='$id_kelas'
                ");

                if (mysqli_num_rows($cek_kelas) > 0) {

                    echo "
                    <script>
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kelas Sudah Ada Wali',
                            text: 'Kelas tersebut sudah memiliki wali kelas',
                            confirmButtonColor: '#2563eb'
                        });
                    </script>
                    ";

                } else {

                    mysqli_query($conn, "
                        INSERT INTO users(
                            username,
                            password,
                            role
                        ) VALUES(
                            '$username',
                            '$password',
                            'wali_kelas'
                        )
                    ");

                    $user_id = mysqli_insert_id($conn);

                    mysqli_query($conn, "
                        INSERT INTO wali_kelas(
                            user_id,
                            nama,
                            nip,
                            no_hp,
                            id_kelas
                        ) VALUES(
                            '$user_id',
                            '$nama',
                            '$nip',
                            '$no_hp',
                            '$id_kelas'
                        )
                    ");

                    echo "
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data wali kelas berhasil ditambahkan',
                            confirmButtonColor: '#2563eb'
                        }).then(() => {
                            window.location='data_wali.php';
                        });
                    </script>
                    ";
                }
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| EDIT WALI KELAS
|--------------------------------------------------------------------------
*/

if (isset($_POST['edit'])) {

    $id         = $_POST['id'];
    $user_id    = $_POST['user_id'];

    $nama       = trim(htmlspecialchars($_POST['nama']));
    $nip        = trim(htmlspecialchars($_POST['nip']));
    $username   = trim(htmlspecialchars($_POST['username']));
    $no_hp      = trim(htmlspecialchars($_POST['no_hp']));
    $id_kelas   = trim($_POST['id_kelas']);

    if (
        empty($nama) ||
        empty($nip) ||
        empty($username) ||
        empty($id_kelas)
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

        // VALIDASI USERNAME
        $cek_username = mysqli_query($conn, "
            SELECT id FROM users
            WHERE username='$username'
            AND id != '$user_id'
        ");

        if (mysqli_num_rows($cek_username) > 0) {

            echo "
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Username Digunakan',
                    text: 'Username sudah dipakai',
                    confirmButtonColor: '#2563eb'
                });
            </script>
            ";

        } else {

            // VALIDASI NIP
            $cek_nip = mysqli_query($conn, "
                SELECT id FROM wali_kelas
                WHERE nip='$nip'
                AND id != '$id'
            ");

            if (mysqli_num_rows($cek_nip) > 0) {

                echo "
                <script>
                    Swal.fire({
                        icon: 'warning',
                        title: 'NIP Digunakan',
                        text: 'NIP sudah tersedia',
                        confirmButtonColor: '#2563eb'
                    });
                </script>
                ";

            } else {

                // VALIDASI KELAS
                $cek_kelas = mysqli_query($conn, "
                    SELECT id FROM wali_kelas
                    WHERE id_kelas='$id_kelas'
                    AND id != '$id'
                ");

                if (mysqli_num_rows($cek_kelas) > 0) {

                    echo "
                    <script>
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kelas Sudah Ada Wali',
                            text: 'Kelas tersebut sudah memiliki wali kelas',
                            confirmButtonColor: '#2563eb'
                        });
                    </script>
                    ";

                } else {

                    mysqli_query($conn, "
                        UPDATE users
                        SET username='$username'
                        WHERE id='$user_id'
                    ");

                    mysqli_query($conn, "
                        UPDATE wali_kelas
                        SET
                            nama='$nama',
                            nip='$nip',
                            no_hp='$no_hp',
                            id_kelas='$id_kelas'
                        WHERE id='$id'
                    ");

                    echo "
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data wali kelas berhasil diupdate',
                            confirmButtonColor: '#2563eb'
                        }).then(() => {
                            window.location='data_wali.php';
                        });
                    </script>
                    ";
                }
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| HAPUS WALI KELAS
|--------------------------------------------------------------------------
*/

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $get = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT * FROM wali_kelas
        WHERE id='$id'
    "));

    if ($get) {

        mysqli_query($conn, "
            DELETE FROM users
            WHERE id='".$get['user_id']."'
        ");

        mysqli_query($conn, "
            DELETE FROM wali_kelas
            WHERE id='$id'
        ");

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data wali kelas berhasil dihapus',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location='data_wali.php';
            });
        </script>
        ";

    } else {

        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Ditemukan',
                text: 'Data wali kelas gagal dihapus',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location='data_wali.php';
            });
        </script>
        ";
    }
}

/*
|--------------------------------------------------------------------------
| DATA WALI KELAS
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "
    SELECT
        wali_kelas.*,
        users.username,
        kelas.nama_kelas
    FROM wali_kelas
    JOIN users
        ON users.id = wali_kelas.user_id
    LEFT JOIN kelas
        ON kelas.id = wali_kelas.id_kelas
    ORDER BY wali_kelas.id DESC
");

/*
|--------------------------------------------------------------------------
| DATA KELAS
|--------------------------------------------------------------------------
*/

$kelas = mysqli_query($conn, "
    SELECT * FROM kelas
    ORDER BY nama_kelas ASC
");

?>

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Data Wali Kelas
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            Kelola data guru, penempatan kelas, dan akses login.
        </p>

    </div>

    <div class="flex items-center gap-2">

        <button onclick="document.getElementById('excel_file').click()"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-file-excel"></i>

            <span class="hidden sm:inline">
                Import Excel
            </span>

        </button>

        <a href="../uploads/template/template_wali_kelas.xlsx"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-download"></i>

            <span class="hidden sm:inline">
                Template
            </span>

        </a>

        <form method="POST" enctype="multipart/form-data" id="formImport" class="hidden">

            <input
                type="file"
                name="file_excel"
                id="excel_file"
                accept=".xlsx,.xls"
                onchange="document.getElementById('formImport').submit();">

        </form>

        <button onclick="openTambahModal()"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-plus"></i>

            <span>
                Tambah Wali Kelas
            </span>

        </button>

    </div>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="overflow-x-auto">

<!-- TAMBAHKAN DI ATAS TABLE -->
        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div class="relative w-full sm:w-80">

                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>

                <input
                type="text"
                id="searchInput"
                class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="Cari nama guru, username, kelas...">

            </div>

        </div>

        <table class="w-full text-left border-collapse">

            <thead>

                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">

                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        No
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Profil Guru
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Wali Kelas Dari
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Username Akun
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody id="tableBody" class="text-sm text-gray-700 divide-y divide-gray-100">

            <?php
            $no = 1;

            while($data = mysqli_fetch_assoc($query)) :
            ?>

                <tr class="hover:bg-blue-50/50 transition-colors group">

                    <td class="px-6 py-4 text-center">
                        <?= $no++; ?>
                    </td>

                    <td class="px-6 py-4">

                        <div>

                            <p class="font-semibold text-gray-800">
                                <?= $data['nama']; ?>
                            </p>

                            <p class="text-xs text-gray-500 mt-0.5">
                                NIP. <?= $data['nip']; ?>
                            </p>

                        </div>

                    </td>

                    <td class="px-6 py-4">

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">

                            <i class="fa-solid fa-chalkboard-user"></i>

                            <?= $data['nama_kelas']; ?>

                        </span>

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-2">

                            <i class="fa-solid fa-circle-user text-gray-400"></i>

                            <span class="font-medium text-gray-600">
                                <?= $data['username']; ?>
                            </span>

                        </div>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <div class="flex items-center justify-center gap-2">

                            <button
                            onclick="openEditModal(
                                '<?= $data['id']; ?>',
                                '<?= $data['user_id']; ?>',
                                '<?= $data['nama']; ?>',
                                '<?= $data['nip']; ?>',
                                '<?= $data['username']; ?>',
                                '<?= $data['no_hp']; ?>',
                                '<?= $data['id_kelas']; ?>'
                            )"
                            class="w-8 h-8 rounded text-yellow-600 hover:bg-yellow-50 flex items-center justify-center transition-colors">

                                <i class="fa-regular fa-pen-to-square"></i>

                            </button>

                            <button
                            onclick="hapusData('<?= $data['id']; ?>')"
                            class="w-8 h-8 rounded text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors">

                                <i class="fa-regular fa-trash-can"></i>

                            </button>

                        </div>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- MODAL EDIT -->

<div id="editModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">

            <h2 class="text-lg font-bold text-gray-800">
                Edit Wali Kelas
            </h2>

            <button onclick="closeEditModal()"
            class="text-gray-400 hover:text-red-500">

                <i class="fa-solid fa-xmark text-xl"></i>

            </button>

        </div>

        <form method="POST" autocomplete="off">

            <input type="hidden" name="id" id="edit_id">
            <input type="hidden" name="user_id" id="edit_user_id">

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Nama Guru
                    </label>

                    <input type="text"
                    name="nama"
                    id="edit_nama"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        NIP
                    </label>

                    <input type="text"
                    name="nip"
                    id="edit_nip"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Username
                    </label>

                    <input type="text"
                    name="username"
                    id="edit_username"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        No HP
                    </label>

                    <input type="text"
                    name="no_hp"
                    id="edit_no_hp"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">

                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Kelas
                    </label>

                    <select
                    name="id_kelas"
                    id="edit_id_kelas"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <option value="">
                            -- Pilih Kelas --
                        </option>

                        <?php
                        mysqli_data_seek($kelas, 0);

                        while($k = mysqli_fetch_assoc($kelas)) :
                        ?>

                            <option value="<?= $k['id']; ?>">
                                <?= $k['nama_kelas']; ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

            </div>

            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-2">

                <button
                type="button"
                onclick="closeEditModal()"
                class="px-4 py-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">

                    Batal

                </button>

                <button
                type="submit"
                name="edit"
                class="px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white">

                    Update

                </button>

            </div>

        </form>

    </div>

</div>

<!-- MODAL TAMBAH -->

<div id="tambahModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">

            <h2 class="text-lg font-bold text-gray-800">
                Tambah Wali Kelas
            </h2>

            <button onclick="closeTambahModal()"
            class="text-gray-400 hover:text-red-500">

                <i class="fa-solid fa-xmark text-xl"></i>

            </button>

        </div>

        <form method="POST" autocomplete="off">

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Nama Guru
                    </label>

                    <input type="text"
                    name="nama"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        NIP
                    </label>

                    <input type="text"
                    name="nip"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Username
                    </label>

                    <input type="text"
                    name="username"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Password
                    </label>

                    <input type="password"
                    name="password"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        No HP
                    </label>

                    <input type="text"
                    name="no_hp"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Kelas
                    </label>

                    <select
                    name="id_kelas"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <option value="">
                            -- Pilih Kelas --
                        </option>

                        <?php
                        mysqli_data_seek($kelas, 0);

                        while($k = mysqli_fetch_assoc($kelas)) :
                        ?>

                            <option value="<?= $k['id']; ?>">
                                <?= $k['nama_kelas']; ?>
                            </option>

                        <?php endwhile; ?>

                    </select>
                </div>

            </div>

            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-2">

                <button
                type="button"
                onclick="closeTambahModal()"
                class="px-4 py-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">

                    Batal

                </button>

                <button
                type="submit"
                name="tambah"
                class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

<script>

function openTambahModal() {

    document.getElementById('tambahModal')
    .classList.replace('hidden', 'flex');
}

function closeTambahModal() {

    document.getElementById('tambahModal')
    .classList.replace('flex', 'hidden');
}

function hapusData(id) {

    Swal.fire({

        title: 'Hapus Data?',
        text: 'Data wali kelas akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'

    }).then((result) => {

        if(result.isConfirmed) {

            window.location =
            'data_wali.php?hapus=' + id;
        }
    });
}

function openEditModal(
    id,
    user_id,
    nama,
    nip,
    username,
    no_hp,
    id_kelas
) {

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_user_id').value = user_id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_nip').value = nip;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_no_hp').value = no_hp;
    document.getElementById('edit_id_kelas').value = id_kelas;

    document.getElementById('editModal')
    .classList.replace('hidden', 'flex');
}

function closeEditModal() {

    document.getElementById('editModal')
    .classList.replace('flex', 'hidden');
}

const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('keyup', function () {

    const keyword = this.value.toLowerCase();

    const rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();

        if (text.includes(keyword)) {

            row.style.display = '';

        } else {

            row.style.display = 'none';

        }

    });

});

</script>

<?php include '../layout/footer.php'; ?>