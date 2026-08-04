<?php
session_start();
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// Ambil kelas wali kelas
$getKelas = mysqli_query($conn,"
    SELECT k.nama_kelas, k.id
    FROM wali_kelas wk
    JOIN kelas k ON wk.id_kelas = k.id
    WHERE wk.user_id = '$user_id'
");

$kelas = mysqli_fetch_assoc($getKelas);

$id_kelas   = $kelas['id'];
$nama_kelas = $kelas['nama_kelas'];

// Ambil siswa
$query = mysqli_query($conn,"
    SELECT *
    FROM siswa
    WHERE id_kelas='$id_kelas'
    ORDER BY nama ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Cetak Data Siswa</title>

<style>
body{
    font-family: Arial, sans-serif;
    font-size: 12px;
}

.judul{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

table th{
    background:#f2f2f2;
}

.text-center{
    text-align:center;
}
</style>

</head>
<body>

<div class="judul">
    <h2>DATA SISWA</h2>
    <h3><?= $nama_kelas ?></h3>
</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama Siswa</th>
            <th width="20%">NISN</th>
            <th width="15%">JK</th>
        </tr>
    </thead>

    <tbody>

    <?php
    $no = 1;

    while($siswa = mysqli_fetch_assoc($query)){
    ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= $siswa['nama'] ?></td>
            <td><?= $siswa['nisn'] ?></td>
            <td class="text-center">
                <?= $siswa['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

<script>
window.print();
</script>

</body>
</html>