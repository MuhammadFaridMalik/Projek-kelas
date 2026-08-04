<?php
date_default_timezone_set('Asia/Jakarta');

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$host     = "localhost";
$username = "your_username";
$password = "your_password";
$database = "your_database_name";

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