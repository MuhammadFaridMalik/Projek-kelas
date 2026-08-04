<?php

session_start();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout...</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    title: 'Yakin ingin logout?',
    text: 'Session login akan dihapus',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#9ca3af',
    confirmButtonText: 'Ya, Logout',
    cancelButtonText: 'Batal',
    reverseButtons: true,
    background: '#ffffff'

}).then((result) => {

    if (result.isConfirmed) {

        Swal.fire({
            icon: 'success',
            title: 'Berhasil Logout',
            text: 'Mengalihkan ke halaman login...',
            timer: 1500,
            showConfirmButton: false
        });

        setTimeout(() => {

            window.location.href = 'logoutController.php';

        }, 1500);

    } else {

        window.history.back();

    }

});

</script>

</body>
</html>