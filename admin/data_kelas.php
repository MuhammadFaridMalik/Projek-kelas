<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php

include '../layout/header.php';
include '../config/koneksi.php';

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if(isset($_POST['import_excel'])){

    $fileName = $_FILES['file_excel']['name'];
    $tmpName  = $_FILES['file_excel']['tmp_name'];

    $ekstensi = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if(!in_array($ekstensi, ['xlsx','xls','csv'])){

        echo "
        <script>
        Swal.fire({
            icon:'error',
            title:'Format Tidak Didukung',
            text:'Gunakan file XLSX, XLS atau CSV'
        });
        </script>";
    }
    else{

        $spreadsheet = IOFactory::load($tmpName);
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $berhasil = 0;
        $gagal = 0;

        foreach($sheet as $key => $row){

            if($key == 0) continue;

            $nama_kelas = trim($row[0]);

            if(empty($nama_kelas)){
                $gagal++;
                continue;
            }

            $cek = mysqli_query($conn,"
                SELECT id
                FROM kelas
                WHERE nama_kelas='$nama_kelas'
            ");

            if(mysqli_num_rows($cek) > 0){
                $gagal++;
                continue;
            }

            $insert = mysqli_query($conn,"
                INSERT INTO kelas(nama_kelas)
                VALUES('$nama_kelas')
            ");

            if($insert){
                $berhasil++;
            }else{
                $gagal++;
            }
        }

        echo "
        <script>
        Swal.fire({
            icon:'success',
            title:'Import Berhasil',
            text:'$berhasil data berhasil diimport, $gagal data gagal'
        }).then(()=>{
            window.location='data_kelas.php';
        });
        </script>";
    }
}

/*
|--------------------------------------------------------------------------
| CRUD KELAS
|--------------------------------------------------------------------------
*/

if (isset($_POST['tambah'])) {

    $nama_kelas = trim(htmlspecialchars($_POST['nama_kelas']));

    if (!empty($nama_kelas)) {

        // VALIDASI DUPLICATE
        $cek = mysqli_query($conn, "
            SELECT id 
            FROM kelas 
            WHERE nama_kelas='$nama_kelas'
        ");

        if (mysqli_num_rows($cek) > 0) {

            echo "
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Data',
                    text: 'Nama kelas sudah tersedia',
                    confirmButtonColor: '#2563eb'
                });
            </script>
            ";

        } else {

            mysqli_query($conn, "
                INSERT INTO kelas(nama_kelas)
                VALUES('$nama_kelas')
            ");

            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data kelas berhasil ditambahkan',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location='data_kelas.php';
                });
            </script>
            ";
        }

    } else {

        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Form Kosong',
                text: 'Nama kelas wajib diisi',
                confirmButtonColor: '#2563eb'
            });
        </script>
        ";
    }
}

/*
|--------------------------------------------------------------------------
| EDIT KELAS
|--------------------------------------------------------------------------
*/

if (isset($_POST['edit'])) {

    $id = $_POST['id'];

    $nama_kelas = trim(htmlspecialchars($_POST['nama_kelas']));

    if (!empty($nama_kelas)) {

        // VALIDASI DUPLICATE SAAT EDIT
        $cek = mysqli_query($conn, "
            SELECT id 
            FROM kelas 
            WHERE nama_kelas='$nama_kelas'
            AND id != '$id'
        ");

        if (mysqli_num_rows($cek) > 0) {

            echo "
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Data',
                    text: 'Nama kelas sudah digunakan',
                    confirmButtonColor: '#2563eb'
                });
            </script>
            ";

        } else {

            mysqli_query($conn, "
                UPDATE kelas
                SET nama_kelas='$nama_kelas'
                WHERE id='$id'
            ");

            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data kelas berhasil diupdate',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location='data_kelas.php';
                });
            </script>
            ";
        }

    } else {

        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Form Kosong',
                text: 'Nama kelas wajib diisi',
                confirmButtonColor: '#2563eb'
            });
        </script>
        ";
    }
}

/*
|--------------------------------------------------------------------------
| HAPUS KELAS
|--------------------------------------------------------------------------
*/

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn, "
        DELETE FROM kelas
        WHERE id='$id'
    ");

    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data kelas berhasil dihapus',
            confirmButtonColor: '#2563eb'
        }).then(() => {
            window.location='data_kelas.php';
        });
    </script>
    ";
}

/*
|--------------------------------------------------------------------------
| DATA KELAS
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "
    SELECT 
        kelas.*,
        wali_kelas.nama AS wali_kelas,
        COUNT(DISTINCT siswa.id) AS total_siswa
    FROM kelas
    LEFT JOIN wali_kelas
        ON wali_kelas.id_kelas = kelas.id
    LEFT JOIN siswa
        ON siswa.id_kelas = kelas.id
    GROUP BY kelas.id
    ORDER BY kelas.id DESC
");

?>

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Data Kelas
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Kelola daftar kelas beserta alokasi wali kelas dan siswa.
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

        <a href="../uploads/template/template_kelas.xlsx"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">

            <i class="fa-solid fa-download"></i>

            <span class="hidden sm:inline">
                Template
            </span>

        </a>

        <form method="POST" enctype="multipart/form-data" id="formImport" class="hidden">

            <input type="hidden" name="import_excel" value="1">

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
                Tambah Kelas
            </span>
        </button>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="relative w-full sm:w-80">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </div>
            <input
            type="text"
            class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
            placeholder="Cari Nama Kelas...">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold border-b border-gray-100 w-12 text-center">
                        No
                    </th>
                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Nama Kelas
                    </th>
                    <th class="px-6 py-4 font-semibold border-b border-gray-100">
                        Wali Kelas
                    </th>
                    <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">
                        Jumlah Siswa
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
                        <span class="inline-flex items-center px-3 py-1 rounded-md text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100">
                            <?= $data['nama_kelas']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if($data['wali_kelas']) : ?>
                            <span class="font-medium text-gray-800">
                                <?= $data['wali_kelas']; ?>
                            </span>

                        <?php else : ?>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600 border border-red-100">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                Belum Ditentukan
                            </span>

                        <?php endif; ?>

                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="inline-flex items-center justify-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1 rounded-full text-xs font-medium text-gray-600">
                            <i class="fa-solid fa-users text-gray-400"></i>
                            <?= $data['total_siswa']; ?> Siswa
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <button
                            onclick="openEditModal(
                                '<?= $data['id']; ?>',
                                '<?= $data['nama_kelas']; ?>'
                            )"
                            class="w-8 h-8 rounded text-yellow-600 hover:bg-yellow-50 flex items-center justify-center transition-colors">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button
                            onclick="hapusKelas('<?= $data['id']; ?>')"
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

<!-- MODAL TAMBAH -->

<div id="tambahModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">
                Tambah Kelas
            </h2>
            <button onclick="closeTambahModal()"
            class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <form method="POST" autocomplete="off">
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kelas
                    </label>
                    <input
                    type="text"
                    name="nama_kelas"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: X RPL 1">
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

<!-- MODAL EDIT -->

<div id="editModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">
                Edit Kelas
            </h2>
            <button onclick="closeEditModal()"
            class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="id" id="edit_id">
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kelas
                    </label>
                    <input
                    type="text"
                    name="nama_kelas"
                    id="edit_nama_kelas"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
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

<script>

function openTambahModal() {

    document.getElementById('tambahModal')
    .classList.replace('hidden', 'flex');
}

function closeTambahModal() {

    document.getElementById('tambahModal')
    .classList.replace('flex', 'hidden');
}

function openEditModal(id, nama) {

    document.getElementById('edit_id').value = id;

    document.getElementById('edit_nama_kelas').value = nama;

    document.getElementById('editModal')
    .classList.replace('hidden', 'flex');
}

function closeEditModal() {

    document.getElementById('editModal')
    .classList.replace('flex', 'hidden');
}

function hapusKelas(id) {

    Swal.fire({

        title: 'Hapus Data?',
        text: 'Data kelas akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'

    }).then((result) => {

        if(result.isConfirmed) {

            window.location =
            'data_kelas.php?hapus=' + id;
        }
    });
}

const searchInput = document.querySelector('input[type="text"]');

searchInput.addEventListener('keyup', function(){

    const keyword = this.value.toLowerCase();

    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();

        row.style.display =
        text.includes(keyword)
        ? ''
        : 'none';
    });
});

</script>

<?php include '../layout/footer.php'; ?>