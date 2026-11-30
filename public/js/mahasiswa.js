document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // SIDEBAR TOGGLE
    // =========================
    const layout = document.querySelector('.sifak-layout');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    function isMobile() {
        return window.innerWidth <= 768;
    }

    function toggleSidebar() {
        if (!layout || !sidebar) return;

        if (isMobile()) {
            // Toggle sidebar pada layar kecil
            sidebar.classList.toggle('sidebar-open');
            layout.classList.toggle('mobile-sidebar-open');

            sidebarToggle.setAttribute(
                'aria-expanded',
                sidebar.classList.contains('sidebar-open')
            );
        } else {
            // Toggle sidebar pada layar desktop
            layout.classList.toggle('sidebar-collapsed');

            sidebarToggle.setAttribute(
                'aria-expanded',
                !layout.classList.contains('sidebar-collapsed')
            );
        }
    }

    function closeSidebarMobile() {
        if (!layout || !sidebar) return;

        sidebar.classList.remove('sidebar-open');
        layout.classList.remove('mobile-sidebar-open');

        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (sidebarToggle && sidebar && layout) {
        sidebarToggle.addEventListener('click', toggleSidebar);

        // Tutup sidebar saat menu dipilih di layar mobile
        sidebar.querySelectorAll('.menu-item').forEach(function (menu) {
            menu.addEventListener('click', function () {
                if (isMobile()) {
                    closeSidebarMobile();
                }
            });
        });

        // Sesuaikan kondisi saat ukuran layar berubah
        window.addEventListener('resize', function () {
            if (!isMobile()) {
                sidebar.classList.remove('sidebar-open');
                layout.classList.remove('mobile-sidebar-open');
            } else {
                layout.classList.remove('sidebar-collapsed');
            }
        });

        // Tutup sidebar mobile ketika klik area luar
        layout.addEventListener('click', function (event) {
            if (
                isMobile() &&
                layout.classList.contains('mobile-sidebar-open') &&
                !sidebar.contains(event.target) &&
                !sidebarToggle.contains(event.target)
            ) {
                closeSidebarMobile();
            }
        });
    }

    // =========================
    // ALERT SUKSES
    // =========================
    const successAlert = document.getElementById('successAlert');
    const alertClose = document.getElementById('alertClose');

    function closeAlert() {
        if (!successAlert) return;

        successAlert.classList.add('alert-hidden');

        setTimeout(function () {
            successAlert.remove();
        }, 500);
    }

    if (successAlert) {
        setTimeout(closeAlert, 4000);
    }

    if (alertClose) {
        alertClose.addEventListener('click', closeAlert);
    }

    // =========================
    // PREVIEW FOTO
    // =========================
    const fotoButtons = document.querySelectorAll('.foto-btn');
    const fotoModal = document.getElementById('fotoModal');
    const previewFoto = document.getElementById('previewFoto');
    const fotoModalClose = document.getElementById('fotoModalClose');

    fotoButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const foto = button.dataset.foto;

            if (foto && fotoModal && previewFoto) {
                previewFoto.src = foto;
                fotoModal.classList.add('modal-active');
            }
        });
    });

    function closeFotoModal() {
        if (fotoModal && previewFoto) {
            fotoModal.classList.remove('modal-active');
            previewFoto.src = '';
        }
    }

    if (fotoModalClose) {
        fotoModalClose.addEventListener('click', closeFotoModal);
    }

    if (fotoModal) {
        fotoModal.addEventListener('click', function (event) {
            if (event.target === fotoModal) {
                closeFotoModal();
            }
        });
    }

    // =========================
    // ESCAPE KEY
    // =========================
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeFotoModal();

            if (isMobile()) {
                closeSidebarMobile();
            }
        }
    });

    // =========================
    // KONFIRMASI HAPUS
    // =========================
    const formHapus = document.querySelectorAll('.form-hapus');

    formHapus.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const yakin = confirm('Yakin ingin menghapus pengaduan ini?');

            if (!yakin) {
                event.preventDefault();
            }
        });
    });

});