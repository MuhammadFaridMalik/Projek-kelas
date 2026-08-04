<?php

session_start();

/*
|--------------------------------------------------------------------------
| VALIDASI LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['login'])) {

    header("Location: ../auth/login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA USER
|--------------------------------------------------------------------------
*/

$nama_user = $_SESSION['username'] ?? $_SESSION['nama'];

$role = $_SESSION['role'];

/*
|--------------------------------------------------------------------------
| ROLE TEXT
|--------------------------------------------------------------------------
*/

$roles = [
    'admin'       => 'Administrator',
    'wali_kelas'  => 'Wali Kelas',
    'siswa'       => 'Siswa'
];

$role_text = $roles[$role] ?? 'User';

/*
|--------------------------------------------------------------------------
| TITLE HALAMAN
|--------------------------------------------------------------------------
*/

$page = "Dashboard";

$page_title = $page . " " . $role_text;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?> - Absensi QR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <?php include 'sidebar.php'; ?>

    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
        
        <header class="sticky top-0 bg-white shadow-sm z-40 w-full px-6 py-4 flex items-center justify-between">
            <div class="flex items-center">
                <button id="mobileMenuBtn" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden mr-4">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h2 class="text-xl font-semibold text-gray-800 hidden sm:block">
                    <?= $page_title; ?>
                </h2>
            </div>
            <div class="flex items-center gap-4">
                <button class="text-gray-500 hover:text-blue-600 transition-colors">
                </button>
                <div class="flex items-center gap-2 cursor-pointer">
                    <div class="hidden md:block text-sm">
                        <p class="font-bold text-gray-700">
                            <?= $nama_user; ?>
                        </p>
                        <p class="text-gray-500 text-xs">
                            <?= $role_text; ?>
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6 sm:p-10 flex-grow">