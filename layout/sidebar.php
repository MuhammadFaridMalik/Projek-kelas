<?php

$current_page = basename($_SERVER['PHP_SELF']);

$role = $_SESSION['role'];

$master_active = in_array($current_page, [
    'data_kelas.php',
    'data_wali.php',
    'data_siswa.php'
]);

?>

<!-- OVERLAY MOBILE -->

<div id="sidebarOverlay"
class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden">
</div>

<!-- SIDEBAR -->

<aside id="sidebar"
class="bg-[#1e293b] text-white w-64 min-h-screen flex flex-col transition-transform duration-300 transform -translate-x-full lg:translate-x-0 fixed top-0 left-0 lg:relative z-50">

    <!-- LOGO -->

    <div class="flex items-center justify-center h-20 border-b border-gray-700">

        <div class="flex items-center gap-3">

            <div class="bg-blue-500 p-2 rounded-lg">
                <i class="fa-solid fa-qrcode text-xl"></i>
            </div>

            <span class="text-xl font-bold tracking-wider">
                Absensi QR
            </span>

        </div>

        <!-- CLOSE MOBILE -->

        <button id="closeMenuBtn"
        class="lg:hidden absolute right-4 text-gray-400 hover:text-white">

            <i class="fa-solid fa-xmark text-xl"></i>

        </button>

    </div>

    <?php if($role == 'wali_kelas') { ?>

    <!-- INFO WALI KELAS -->

    <div class="px-6 py-4 border-b border-gray-800 bg-gray-900/50">

        <p class="text-xs text-gray-400 mb-1">
            Wali Kelas Dari
        </p>

        <div class="flex items-center gap-2 font-bold text-blue-400">

            <i class="fa-solid fa-chalkboard-user"></i>

            <span>
                <?= $_SESSION['nama_kelas']; ?>
            </span>

        </div>

    </div>

    <?php } ?>

    <?php if($role == 'siswa') { ?>

    <!-- PROFILE SISWA -->

    <div class="px-6 py-5 border-b border-gray-800 bg-gray-900/50 flex flex-col items-center text-center">

        <img
        src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']); ?>&background=0D8ABC&color=fff"
        alt="Profil Siswa"
        class="w-16 h-16 rounded-full border-2 border-blue-500 mb-3 object-cover shadow-md">

        <h3 class="font-bold text-gray-100 line-clamp-1">
            <?= $_SESSION['nama']; ?>
        </h3>

        <p class="text-xs text-gray-400 mt-1">
            NISN. <?= $_SESSION['nisn']; ?>
        </p>

        <span class="mt-2 bg-blue-600/20 text-blue-400 border border-blue-500/30 text-[10px] font-bold px-3 py-1 rounded-full">

            <?= $_SESSION['nama_kelas']; ?>

        </span>

    </div>

    <?php } ?>

    <!-- MENU -->

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

        <?php if($role == 'admin') { ?>

        <!-- DASHBOARD -->

        <a href="../admin/dashboard.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'dashboard.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-house w-5 text-center"></i>

            <span class="font-medium">
                Dashboard
            </span>

        </a>

        <!-- DATA MASTER -->

        <div>

            <button onclick="toggleDropdown('masterMenu')"
            class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors
            <?= $master_active
            ? 'bg-gray-800 text-white'
            : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

                <div class="flex items-center gap-3">

                    <i class="fa-solid fa-database w-5 text-center"></i>

                    <span class="font-medium">
                        Data Master
                    </span>

                </div>

                <i id="masterMenu-icon"
                class="fa-solid fa-chevron-down text-xs transition-transform duration-200
                <?= $master_active ? 'rotate-180' : ''; ?>">
                </i>

            </button>

            <div id="masterMenu"
            class="<?= $master_active ? 'flex' : 'hidden'; ?>
            flex-col gap-1 pl-11 pr-4 py-2 mt-1 bg-gray-800/50 rounded-lg">

                <a href="../admin/data_kelas.php"
                class="block py-2 text-sm
                <?= ($current_page == 'data_kelas.php')
                ? 'text-white font-semibold'
                : 'text-gray-400 hover:text-white'; ?>">
                    Data Kelas
                </a>

                <a href="../admin/data_wali.php"
                class="block py-2 text-sm
                <?= ($current_page == 'data_wali.php')
                ? 'text-white font-semibold'
                : 'text-gray-400 hover:text-white'; ?>">
                    Data Wali Kelas
                </a>

                <a href="../admin/data_siswa.php"
                class="block py-2 text-sm
                <?= ($current_page == 'data_siswa.php')
                ? 'text-white font-semibold'
                : 'text-gray-400 hover:text-white'; ?>">
                    Data Siswa
                </a>

            </div>

        </div>

        <!-- SCAN QR -->

        <a href="../admin/scan_qr.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'scan_qr.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-expand w-5 text-center"></i>

            <span class="font-medium">
                Scan QR Cepat
            </span>

        </a>

        <!-- REKAP -->

        <a href="../admin/rekap_absensi.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'rekap_absensi.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-file-signature w-5 text-center"></i>

            <span class="font-medium">
                Rekapan Absensi
            </span>

        </a>

        <!-- DATA IZIN -->

        <a href="../admin/data_izin.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'data_izin.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-envelope-open-text w-5 text-center"></i>

            <span class="font-medium">
                Data Izin
            </span>

        </a>

        <!-- SETTING -->

        <a href="../admin/setting.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'setting.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-gear w-5 text-center"></i>

            <span class="font-medium">
                Setting Sistem
            </span>

        </a>

        <?php } ?>

        <?php if($role == 'wali_kelas') { ?>

        <!-- DASHBOARD -->

        <a href="../wali/dashboard.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'dashboard.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-house w-5 text-center"></i>

            <span class="font-medium">
                Dashboard
            </span>

        </a>

        <!-- SISWA -->

        <a href="../wali/data_siswa.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'data_siswa.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-users w-5 text-center"></i>

            <span class="font-medium">
                Siswa Kelasku
            </span>

        </a>

        <!-- REKAP -->

        <a href="../wali/rekap_kelas.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'rekap_kelas.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-clipboard-list w-5 text-center"></i>

            <span class="font-medium">
                Rekapan Absensi
            </span>

        </a>

        <!-- VALIDASI IZIN -->

        <a href="../wali/validasi_izin.php"
        class="flex items-center justify-between px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'validasi_izin.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <div class="flex items-center gap-3">

                <i class="fa-solid fa-envelope-open-text w-5 text-center"></i>

                <span class="font-medium">
                    Validasi Izin
                </span>

            </div>

        </a>

        <?php } ?>

        <?php if($role == 'siswa') { ?>

        <!-- DASHBOARD -->

        <a href="../siswa/dashboard.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'dashboard.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-house w-5 text-center"></i>

            <span class="font-medium">
                Beranda Saya
            </span>

        </a>

        <!-- QR CODE -->

        <a href="../siswa/qr_code.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'qr_code.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-qrcode w-5 text-center"></i>

            <span class="font-medium">
                QR Code Saya
            </span>

        </a>

        <!-- RIWAYAT -->

        <a href="../siswa/riwayat_absen.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'riwayat_absen.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>

            <span class="font-medium">
                Riwayat Absensi
            </span>

        </a>

        <!-- PENGAJUAN IZIN -->

        <a href="../siswa/pengajuan_izin.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
        <?= ($current_page == 'pengajuan_izin.php')
        ? 'bg-blue-600 text-white'
        : 'text-gray-300 hover:bg-gray-800 hover:text-white'; ?>">

            <i class="fa-solid fa-file-pen w-5 text-center"></i>

            <span class="font-medium">
                Pengajuan Izin
            </span>

        </a>

        <?php } ?>

    </nav>

    <!-- LOGOUT -->

    <div class="p-4 border-t border-gray-700">

        <a href="../auth/logout.php"
        class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-lg transition-colors">

            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>

            <span class="font-medium">
                Keluar
            </span>

        </a>

    </div>

</aside>