
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // SIDEBAR TOGGLE
    // =====================================

    const layout = document.querySelector('.sifak-layout');
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    function isMobile() {
        return window.innerWidth <= 768;
    }

    // UPDATE STATUS TOMBOL HAMBURGER
    function updateSidebarAccessibility(isOpen) {
        if (sidebarToggle) {
            sidebarToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        }
    }

    // BUKA / TUTUP SIDEBAR
    function toggleSidebar() {
        if (!layout || !sidebar || !sidebarToggle) return;

        if (isMobile()) {

            const isOpen = sidebar.classList.contains('sidebar-open');

            if (isOpen) {
                closeSidebarMobile();
            } else {
                sidebar.classList.add('sidebar-open');
                layout.classList.add('mobile-sidebar-open');

                updateSidebarAccessibility(true);
            }

        } else {

            layout.classList.toggle('sidebar-collapsed');

            const isOpen =
                !layout.classList.contains('sidebar-collapsed');

            updateSidebarAccessibility(isOpen);
        }
    }

    // TUTUP SIDEBAR MOBILE
    function closeSidebarMobile() {
        if (!layout || !sidebar) return;

        sidebar.classList.remove('sidebar-open');
        layout.classList.remove('mobile-sidebar-open');

        updateSidebarAccessibility(false);
    }

    // RESET STATUS SIDEBAR SAAT UKURAN LAYAR BERUBAH
    function handleSidebarResize() {
        if (!layout || !sidebar) return;

        if (isMobile()) {

            // Mobile tidak menggunakan mode collapsed desktop
            layout.classList.remove('sidebar-collapsed');

            closeSidebarMobile();

        } else {

            // Desktop tidak menggunakan mode sidebar mobile
            sidebar.classList.remove('sidebar-open');
            layout.classList.remove('mobile-sidebar-open');

            const isOpen =
                !layout.classList.contains('sidebar-collapsed');

            updateSidebarAccessibility(isOpen);
        }
    }

    if (sidebarToggle && sidebar && layout) {

        // STATUS AWAL
        if (isMobile()) {
            closeSidebarMobile();
        } else {
            updateSidebarAccessibility(
                !layout.classList.contains('sidebar-collapsed')
            );
        }

        // EVENT TOMBOL HAMBURGER
        sidebarToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleSidebar();
        });

        // TUTUP SIDEBAR SAAT MENU DIPILIH DI MOBILE
        sidebar.querySelectorAll('.menu-item').forEach(function (menu) {

            menu.addEventListener('click', function () {

                if (isMobile()) {
                    closeSidebarMobile();
                }

            });

        });

        // TUTUP SIDEBAR SAAT KLIK DI LUAR SIDEBAR
        document.addEventListener('click', function (event) {

            if (
                isMobile() &&
                layout.classList.contains('mobile-sidebar-open') &&
                !sidebar.contains(event.target) &&
                !sidebarToggle.contains(event.target)
            ) {
                closeSidebarMobile();
            }

        });

        // SAAT UKURAN LAYAR BERUBAH
        window.addEventListener('resize', handleSidebarResize);
    }


    
// =====================================
// FILTER STATUS ARSIP
// =====================================

const filterWrapper = document.getElementById('archiveFilterWrapper');
const filterBtn = document.getElementById('archiveFilterBtn');
const filterDropdown = document.getElementById('archiveFilterDropdown');

const filterOptions = document.querySelectorAll('.filter-option');

const tableRows = document.querySelectorAll(
    '#archiveTableBody tr[data-status]'
);

const filterEmptyRow = document.getElementById('archiveEmptyRow');

const filterEmptyMessage = document.getElementById(
    'archiveEmptyMessage'
);

const namaStatus = {
    semua: 'Semua',
    selesai: 'Selesai',
    ditolak: 'Ditolak'
};


// BUKA / TUTUP DROPDOWN
function toggleFilterDropdown() {

    if (!filterDropdown || !filterBtn) return;

    const isOpen = filterDropdown.classList.toggle('show');

    filterBtn.classList.toggle('active', isOpen);

    filterBtn.setAttribute(
        'aria-expanded',
        isOpen ? 'true' : 'false'
    );
}


// TUTUP DROPDOWN
function closeFilterDropdown() {

    if (!filterDropdown || !filterBtn) return;

    filterDropdown.classList.remove('show');

    filterBtn.classList.remove('active');

    filterBtn.setAttribute('aria-expanded', 'false');
}


// TERAPKAN FILTER
function applyStatusFilter(status) {

    let visibleCount = 0;

    tableRows.forEach(function (row) {

        const rowStatus = (row.dataset.status || '')
            .trim()
            .toLowerCase();

        const shouldShow =
            status === 'semua' || rowStatus === status;

        row.classList.toggle('filter-hidden', !shouldShow);

        if (shouldShow) {
            visibleCount++;
        }

    });


    // PESAN DATA KOSONG
    if (filterEmptyRow) {

        const showEmpty = visibleCount === 0;

        filterEmptyRow.style.display = showEmpty
            ? 'table-row'
            : 'none';

        if (filterEmptyMessage) {

            if (status === 'semua') {

                filterEmptyMessage.textContent =
                    'Belum ada arsip pengaduan.';

            } else {

                filterEmptyMessage.textContent =
                    'Belum ada pengaduan dengan status ' +
                    namaStatus[status] + '.';

            }

        }

    }


    // UPDATE PILIHAN FILTER
    filterOptions.forEach(function (option) {

        const active = option.dataset.filter === status;

        option.classList.toggle('active', active);

        option.setAttribute(
            'aria-pressed',
            active ? 'true' : 'false'
        );

    });

}


// EVENT FILTER
if (filterBtn && filterDropdown) {

    // KLIK TOMBOL FILTER
    filterBtn.addEventListener('click', function (event) {

        event.stopPropagation();

        toggleFilterDropdown();

    });


    // PILIH STATUS
    filterOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            const selectedStatus = option.dataset.filter;

            applyStatusFilter(selectedStatus);

            closeFilterDropdown();

        });

    });


    // KLIK DI LUAR DROPDOWN
    document.addEventListener('click', function (event) {

        if (
            filterWrapper &&
            !filterWrapper.contains(event.target)
        ) {

            closeFilterDropdown();

        }

    });

}


// FILTER AWAL
applyStatusFilter('semua');



    // =====================================
    // PREVIEW FOTO
    // =====================================

    const fotoButtons = document.querySelectorAll('.foto-btn');

    const fotoModal = document.getElementById('fotoModal');

    const previewFoto = document.getElementById('previewFoto');

    const fotoModalClose = document.getElementById('fotoModalClose');


    // BUKA PREVIEW FOTO
    fotoButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const foto = button.dataset.foto;

            if (foto && fotoModal && previewFoto) {

                previewFoto.src = foto;

                fotoModal.classList.add('modal-active');

            }

        });

    });


    // TUTUP PREVIEW FOTO
    function closeFotoModal() {

        if (fotoModal && previewFoto) {

            fotoModal.classList.remove('modal-active');

            previewFoto.src = '';

        }

    }


    if (fotoModalClose) {

        fotoModalClose.addEventListener(
            'click',
            closeFotoModal
        );

    }


    if (fotoModal) {

        fotoModal.addEventListener('click', function (event) {

            if (event.target === fotoModal) {

                closeFotoModal();

            }

        });

    }


    // =====================================
    // ALERT SUKSES
    // =====================================

    const successAlert = document.getElementById('successAlert');

    const alertClose = document.getElementById('alertClose');


    // TUTUP ALERT
    function closeAlert() {

        if (!successAlert) return;

        successAlert.classList.add('alert-hidden');

        setTimeout(function () {

            successAlert.remove();

        }, 500);

    }


    // ALERT HILANG OTOMATIS
    if (successAlert) {

        setTimeout(closeAlert, 4000);

    }


    // TUTUP ALERT MANUAL
    if (alertClose) {

        alertClose.addEventListener(
            'click',
            closeAlert
        );

    }


    // =====================================
    // KONFIRMASI HAPUS
    // =====================================

    const formHapus = document.querySelectorAll('.form-hapus');

    formHapus.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const yakin = confirm(
                'Yakin ingin menghapus pengaduan ini?'
            );

            if (!yakin) {

                event.preventDefault();

            }

        });

    });


    // =====================================
    // ESCAPE KEY
    // =====================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            // Tutup filter
            closeFilterDropdown();

            // Tutup modal foto
            closeFotoModal();

            // Tutup sidebar mobile
            if (isMobile()) {

                closeSidebarMobile();

            }

        }

    });

});