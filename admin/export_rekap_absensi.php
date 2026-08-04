<?php

include '../config/koneksi.php';

$where = "WHERE 1=1";

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

if(isset($_GET['start_date']) && $_GET['start_date'] != ''){

    $start_date = $_GET['start_date'];

    $where .= " AND absensi.tanggal >= '$start_date'";
}

if(isset($_GET['end_date']) && $_GET['end_date'] != ''){

    $end_date = $_GET['end_date'];

    $where .= " AND absensi.tanggal <= '$end_date'";
}

if(isset($_GET['kelas']) && $_GET['kelas'] != ''){

    $kelas = $_GET['kelas'];

    $where .= " AND siswa.id_kelas = '$kelas'";
}

if(isset($_GET['status']) && $_GET['status'] != ''){

    $status = $_GET['status'];

    $where .= " AND absensi.status = '$status'";
}

/*
|--------------------------------------------------------------------------
| NAMA FILE
|--------------------------------------------------------------------------
*/

$nama_file = "Rekap_Absensi";

if(!empty($_GET['start_date']) && !empty($_GET['end_date'])){

    $nama_file .= "_" .
    date('d-m-Y', strtotime($_GET['start_date'])) .
    "_sampai_" .
    date('d-m-Y', strtotime($_GET['end_date']));
}
else{

    $nama_file .= "_" . date('d-m-Y');
}

$nama_file .= ".xls";

/*
|--------------------------------------------------------------------------
| HEADER EXCEL
|--------------------------------------------------------------------------
*/

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$nama_file\"");

/*
|--------------------------------------------------------------------------
| QUERY
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "

    SELECT

        absensi.tanggal,
        absensi.jam_masuk,
        absensi.status,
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

<table border="1">

    <thead>

        <tr>

            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Siswa</th>
            <th>NISN</th>
            <th>Kelas</th>
            <th>Jam Masuk</th>
            <th>Status</th>

        </tr>

    </thead>

    <tbody>

        <?php
        $no = 1;

        while($data = mysqli_fetch_assoc($query)):
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td>
                <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
            </td>

            <td>
                <?= $data['nama']; ?>
            </td>

            <td>
                <?= $data['nisn']; ?>
            </td>

            <td>
                <?= $data['nama_kelas']; ?>
            </td>

            <td>
                <?= substr($data['jam_masuk'],0,5); ?>
            </td>

            <td>
                <?= strtoupper($data['status']); ?>
            </td>

        </tr>

        <?php endwhile; ?>

    </tbody>

</table>