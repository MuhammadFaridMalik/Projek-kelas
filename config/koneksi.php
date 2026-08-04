<?php
date_default_timezone_set('Asia/Jakarta');

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$host     = "localhost";
$username = "root";
$password = "";
$database = "db_absensi";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>