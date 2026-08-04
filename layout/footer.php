</main> <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="px-6 py-4 flex flex-col sm:flex-row items-center justify-between text-sm text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> Sistem Absensi Pintar QR Code.</p>
                <p class="mt-2 sm:mt-0">Dibuat untuk Manajemen Sekolah Modern.</p>
            </div>
        </footer>

    </div> 

<script>

function toggleDropdown(menuId) {

    const menu = document.getElementById(menuId);

    const icon = document.getElementById(menuId + '-icon');

    menu.classList.toggle('hidden');

    menu.classList.toggle('flex');

    icon.classList.toggle('rotate-180');
}

/*
|--------------------------------------------------------------------------
| MOBILE SIDEBAR
|--------------------------------------------------------------------------
*/

const sidebar = document.getElementById('sidebar');

const sidebarOverlay = document.getElementById('sidebarOverlay');

const mobileMenuBtn = document.getElementById('mobileMenuBtn');

const closeMenuBtn = document.getElementById('closeMenuBtn');

/*
|--------------------------------------------------------------------------
| OPEN SIDEBAR
|--------------------------------------------------------------------------
*/

if (mobileMenuBtn) {

    mobileMenuBtn.addEventListener('click', () => {

        sidebar.classList.remove('-translate-x-full');

        sidebarOverlay.classList.remove('hidden');

    });
}

/*
|--------------------------------------------------------------------------
| CLOSE SIDEBAR
|--------------------------------------------------------------------------
*/

function closeSidebar() {

    sidebar.classList.add('-translate-x-full');

    sidebarOverlay.classList.add('hidden');
}

if (closeMenuBtn) {

    closeMenuBtn.addEventListener('click', closeSidebar);

}

if (sidebarOverlay) {

    sidebarOverlay.addEventListener('click', closeSidebar);

}

</script>
</body>
</html>