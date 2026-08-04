<?php

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

include '../layout/header.php';
include '../config/koneksi.php';

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

/*
|--------------------------------------------------------------------------
| IMPORT EXCEL
|--------------------------------------------------------------------------
*/
if (isset($_FILES['file_excel'])) {

    $file = $_FILES['file_excel']['tmp_name'];

    try {

        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $berhasil = 0;
        $gagal = 0;

        foreach ($sheet as $key => $row) {

            if ($key == 0) continue;

            $nisn       = trim($row[0]);
            $nama       = trim($row[1]);
            $jk         = strtoupper(trim($row[2]));
            $username   = trim($row[3]);
            $password   = trim($row[4]);
            $nama_kelas = trim($row[5]);

            if (empty($nisn) || empty($nama) || empty($jk) || empty($username) || empty($password) || empty($nama_kelas)) {
                $gagal++;
                continue;
            }

            if ($jk != 'L' && $jk != 'P') {
                $gagal++;
                continue;
            }

            $cek_kelas = mysqli_query($conn, "SELECT id FROM kelas WHERE nama_kelas='$nama_kelas'");
            if (mysqli_num_rows($cek_kelas) == 0) {
                $gagal++;
                continue;
            }

            $id_kelas = mysqli_fetch_assoc($cek_kelas)['id'];

            $cek_siswa = mysqli_query($conn, "SELECT id FROM siswa WHERE nisn='$nisn'");
            if (mysqli_num_rows($cek_siswa) > 0) {
                $gagal++;
                continue;
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($conn, "
                INSERT INTO users(username,password,role)
                VALUES('$username','$hash','siswa')
            ");

            $user_id = mysqli_insert_id($conn);
            $qr_code = $nisn;

            mysqli_query($conn, "
                INSERT INTO siswa(user_id,nisn,nama,jk,id_kelas,qr_code)
                VALUES('$user_id','$nisn','$nama','$jk','$id_kelas','$qr_code')
            ");

            $berhasil++;
        }

        echo "<script>
        Swal.fire({
            icon:'success',
            title:'Import Selesai',
            text:'$berhasil berhasil, $gagal gagal'
        }).then(()=>{location='data_siswa.php';});
        </script>";

    } catch (Exception $e) {

        echo "<script>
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
| TAMBAH SISWA
|--------------------------------------------------------------------------
*/
if (isset($_POST['tambah'])) {

    $nama     = trim(htmlspecialchars($_POST['nama']));
    $nisn     = trim(htmlspecialchars($_POST['nisn']));
    $jk       = $_POST['jk'];
    $username = trim(htmlspecialchars($_POST['username']));
    $password = $_POST['password'];
    $id_kelas = $_POST['id_kelas'];

    if (empty($nama) || empty($nisn) || empty($jk) || empty($username) || empty($password) || empty($id_kelas)) {

        echo "<script>
        Swal.fire({
            icon:'warning',
            title:'Form Kosong',
            text:'Semua field wajib diisi'
        });
        </script>";

    } else {

        $cek_username = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        $cek_nisn = mysqli_query($conn, "SELECT id FROM siswa WHERE nisn='$nisn'");

        if (mysqli_num_rows($cek_username) > 0) {

            echo "<script>
            Swal.fire({icon:'warning',title:'Username Dipakai'});
            </script>";

        } elseif (mysqli_num_rows($cek_nisn) > 0) {

            echo "<script>
            Swal.fire({icon:'warning',title:'NISN Sudah Ada'});
            </script>";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $qr_code = $nisn;

            mysqli_query($conn, "
                INSERT INTO users(username,password,role)
                VALUES('$username','$hash','siswa')
            ");

            $user_id = mysqli_insert_id($conn);

            mysqli_query($conn, "
                INSERT INTO siswa(user_id,nisn,nama,jk,id_kelas,qr_code)
                VALUES('$user_id','$nisn','$nama','$jk','$id_kelas','$qr_code')
            ");

            echo "<script>
            Swal.fire({
                icon:'success',
                title:'Berhasil',
                text:'Data siswa ditambahkan'
            }).then(()=>location='data_siswa.php');
            </script>";
        }
    }
}

/*
|--------------------------------------------------------------------------
| EDIT SISWA
|--------------------------------------------------------------------------
*/
if (isset($_POST['edit'])) {

    $id       = $_POST['id'];
    $user_id  = $_POST['user_id'];
    $nama     = trim(htmlspecialchars($_POST['nama']));
    $nisn     = trim(htmlspecialchars($_POST['nisn']));
    $jk       = $_POST['jk'];
    $username = trim(htmlspecialchars($_POST['username']));
    $password = $_POST['password'];
    $id_kelas = $_POST['id_kelas'];

    if (empty($nama) || empty($nisn) || empty($jk) || empty($username) || empty($id_kelas)) {

        echo "<script>
        Swal.fire({icon:'warning',title:'Form Kosong'});
        </script>";

    } else {
        $cek_nisn = mysqli_query($conn, "SELECT id FROM siswa WHERE nisn='$nisn' AND id!='$id'");

         if (mysqli_num_rows($cek_nisn) > 0) {

            echo "<script>Swal.fire({icon:'warning',title:'NISN dipakai'});</script>";

        } else {

            if (!empty($password)) {

                $hash = password_hash($password, PASSWORD_DEFAULT);

                mysqli_query($conn, "
                    UPDATE users
                    SET password='$hash'
                    WHERE id='$user_id'
                ");
            }

            mysqli_query($conn, "
                UPDATE siswa SET
                    nama='$nama',
                    nisn='$nisn',
                    jk='$jk',
                    id_kelas='$id_kelas',
                    qr_code='$nisn'
                WHERE id='$id'
            ");

            echo "<script>
            Swal.fire({
                icon:'success',
                title:'Berhasil',
                text:'Data siswa berhasil diperbarui'
            }).then(()=>location='data_siswa.php');
            </script>";
        }
    }
}

/*
|--------------------------------------------------------------------------
| HAPUS SISWA
|--------------------------------------------------------------------------
*/
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'"));

    if ($data) {

        mysqli_query($conn, "DELETE FROM users WHERE id='{$data['user_id']}'");
        mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");

        echo "<script>
        Swal.fire({
            icon:'success',
            title:'Dihapus'
        }).then(()=>location='data_siswa.php');
        </script>";
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH & DATA
|--------------------------------------------------------------------------
*/
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$query = mysqli_query($conn, "
SELECT siswa.*, users.username, kelas.nama_kelas
FROM siswa
JOIN users ON users.id = siswa.user_id
LEFT JOIN kelas ON kelas.id = siswa.id_kelas
WHERE siswa.nama LIKE '%$search%'
OR siswa.nisn LIKE '%$search%'
OR users.username LIKE '%$search%'
OR kelas.nama_kelas LIKE '%$search%'
ORDER BY siswa.id DESC
");

$kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");

?>

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Data Siswa
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            Kelola data induk siswa dan cetak QR Code.
        </p>

    </div>

    <div class="flex items-center gap-2">

        <!-- SEARCH -->
        <form method="GET" class="flex items-center">

            <div class="relative">

                <input
                type="text"
                name="search"
                value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>"
                placeholder="Cari siswa..."
                class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">

                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>

            </div>

        </form>

        <button onclick="document.getElementById('excel_file').click()"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-file-excel"></i>

            <span class="hidden sm:inline">
                Import Excel
            </span>

        </button>

        <form method="POST" enctype="multipart/form-data" id="formImport" class="hidden">
            <input
                type="file"
                name="file_excel"
                id="excel_file"
                accept=".xlsx,.xls"
                onchange="document.getElementById('formImport').submit();">
        </form>

        <a href="../uploads/template/template_absensi.xlsx"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-download"></i>

            <span class="hidden sm:inline">
                Template
            </span>

        </a>

        <button onclick="openTambahModal()"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-plus"></i>

            <span>
                Tambah Siswa
            </span>

        </button>

    </div>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead>

                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">

                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        No
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Profil Siswa
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        NISN
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Jenis Kelamin
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Kelas
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        QR Code
                    </th>

                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">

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
                                Siswa
                            </p>

                        </div>

                    </td>

                    <td class="px-6 py-4 font-medium">
                        <?= $data['nisn']; ?>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <?= $data['jk'] == 'L'
                            ? '<span class="text-blue-600 font-semibold">L</span>'
                            : '<span class="text-pink-600 font-semibold">P</span>'; ?>
                    </td>

                    <td class="px-6 py-4">

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">

                            <?= $data['nama_kelas']; ?>

                        </span>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <button
                        onclick="lihatQR('<?= $data['nisn']; ?>')"
                        class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors">

                            <i class="fa-solid fa-qrcode text-lg"></i>

                        </button>

                    </td>

                    <td class="px-6 py-4 text-center">

                        <div class="flex items-center justify-center gap-2">

                            <button
                            onclick="openEditModal(
                                '<?= $data['id']; ?>',
                                '<?= $data['user_id']; ?>',
                                '<?= $data['nama']; ?>',
                                '<?= $data['nisn']; ?>',
                                '<?= $data['jk']; ?>',
                                '<?= $data['username']; ?>',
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
                Edit Siswa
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
                        Nama Siswa
                    </label>

                    <input type="text"
                    name="nama"
                    id="edit_nama"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

                <div>

                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        NISN
                    </label>

                    <input type="text"
                    name="nisn"
                    id="edit_nisn"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Jenis Kelamin
                    </label>

                    <select name="jk" id="edit_jk" required
                        class="w-full border rounded-xl px-4 py-3">

                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>

                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="edit_username"
                        readonly
                        class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 cursor-not-allowed">
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Kosongkan jika tidak diubah"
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
                Tambah Siswa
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
                        Nama Siswa
                    </label>

                    <input type="text"
                    name="nama"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        NISN
                    </label>

                    <input type="text"
                    name="nisn"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Jenis Kelamin
                    </label>

                    <select name="jk"
                        class="w-full border rounded-xl px-4 py-3">

                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>

                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Username
                    </label>

                    <input type="text"
                    name="username"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700 mb-2 block">
                        Password
                    </label>

                    <input type="password"
                    name="password"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">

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
        text: 'Data siswa akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'

    }).then((result) => {

        if(result.isConfirmed) {

            window.location =
            'data_siswa.php?hapus=' + id;
        }
    });
}

function lihatQR(qr) {

    Swal.fire({

        title: 'QR Code Siswa',
        html: `
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${qr}" class="mx-auto rounded-xl">
            <p class="mt-4 text-sm text-gray-500">${qr}</p>
        `,
        confirmButtonColor: '#2563eb'

    });
}

function openEditModal(id,user_id,nama,nisn,jk,username,id_kelas){
    document.getElementById('edit_id').value=id;
    document.getElementById('edit_user_id').value=user_id;
    document.getElementById('edit_nama').value=nama;
    document.getElementById('edit_nisn').value=nisn;
    document.getElementById('edit_jk').value=jk;
    document.getElementById('edit_username').value=username;
    document.getElementById('edit_id_kelas').value=id_kelas;

    document.getElementById('editModal').classList.replace('hidden','flex');
}

function closeEditModal(){
    document.getElementById('editModal').classList.replace('flex','hidden');
}

</script>

<?php include '../layout/footer.php'; ?>