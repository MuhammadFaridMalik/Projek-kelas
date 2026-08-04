<?php

session_start();

include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| INPUT
|--------------------------------------------------------------------------
*/

$username = trim($_POST['username']);
$password = trim($_POST['password']);

/*
|--------------------------------------------------------------------------
| VALIDASI KOSONG
|--------------------------------------------------------------------------
*/

if (empty($username) || empty($password)) {
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'warning',
    title: 'Form Kosong',
    text: 'Username dan password wajib diisi.',
    confirmButtonColor: '#2563eb'
}).then(() => {

    window.location.href = 'login.php';

});

</script>

</body>
</html>

<?php
exit;
}

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

$queryAdmin = mysqli_query($conn, "
    SELECT * FROM users
    WHERE username = '$username'
    AND role = 'admin'
");

if (mysqli_num_rows($queryAdmin) > 0) {

    $admin = mysqli_fetch_assoc($queryAdmin);

    if (password_verify($password, $admin['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = $admin['role'];
        $_SESSION['username'] = $admin['username'];

?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Login Admin Berhasil',
    showConfirmButton: false,
    timer: 1800
}).then(() => {

    window.location.href = '../admin/dashboard.php';

});

</script>

</body>
</html>

<?php
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LOGIN WALI KELAS
| Bisa login menggunakan:
| - Username
| - NIP
|--------------------------------------------------------------------------
*/

$queryWali = mysqli_query($conn, "
    SELECT 
        users.id AS user_id,
        users.username,
        users.password,
        users.role,
        wali_kelas.nama,
        wali_kelas.nip,
        kelas.nama_kelas
    FROM wali_kelas
    JOIN users ON users.id = wali_kelas.user_id
    LEFT JOIN kelas ON kelas.id = wali_kelas.id_kelas
    WHERE users.username = '$username'
    OR wali_kelas.nip = '$username'
");

if (mysqli_num_rows($queryWali) > 0) {

    $wali = mysqli_fetch_assoc($queryWali);

    if (password_verify($password, $wali['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $wali['user_id'];
        $_SESSION['role'] = $wali['role'];
        $_SESSION['nama'] = $wali['nama'];
        $_SESSION['nama_kelas'] = $wali['nama_kelas'];
        $_SESSION['username'] = $wali['username'];

?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Login Wali Kelas Berhasil',
    text: 'Selamat datang <?= $wali['nama']; ?>',
    showConfirmButton: false,
    timer: 1800
}).then(() => {

    window.location.href = '../wali/dashboard.php';

});

</script>

</body>
</html>

<?php
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LOGIN SISWA
| Bisa login menggunakan:
| - Username
| - NISN
|--------------------------------------------------------------------------
*/

$querySiswa = mysqli_query($conn, "
    SELECT 
        users.id AS user_id,
        users.username,
        users.password,
        users.role,
        siswa.nama,
        siswa.nisn,
        kelas.nama_kelas
    FROM siswa
    JOIN users ON users.id = siswa.user_id
    LEFT JOIN kelas ON kelas.id = siswa.id_kelas
    WHERE 
        siswa.nisn = '$username'
        OR users.username = '$username'
");

if (mysqli_num_rows($querySiswa) > 0) {

    $siswa = mysqli_fetch_assoc($querySiswa);

    if (password_verify($password, $siswa['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $siswa['user_id'];
        $_SESSION['role'] = $siswa['role'];

        $_SESSION['nama'] = $siswa['nama'];
        $_SESSION['nisn'] = $siswa['nisn'];
        $_SESSION['nama_kelas'] = $siswa['nama_kelas'];

?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Login Siswa Berhasil',
    text: 'Selamat datang <?= $siswa['nama']; ?>',
    showConfirmButton: false,
    timer: 1800
}).then(() => {

    window.location.href = '../siswa/dashboard.php';

});

</script>

</body>
</html>

<?php
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LOGIN GAGAL
|--------------------------------------------------------------------------
*/

?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: 'Username / NISN / NIP atau password salah.',
    confirmButtonColor: '#dc2626'
}).then(() => {

    window.location.href = 'login.php';

});

</script>

</body>
</html>