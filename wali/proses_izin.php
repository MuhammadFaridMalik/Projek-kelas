<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "
    UPDATE izin 
    SET status='$status'
    WHERE id='$id'
");

header("Location: validasi_izin.php");
exit;