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

    function toggleSidebar() {
        if (!layout || !sidebar) return;

        if (isMobile()) {
            sidebar.classList.toggle('sidebar-open');
            layout.classList.toggle('mobile-sidebar-open');

            sidebarToggle.setAttribute(
                'aria-expanded',
                sidebar.classList.contains('sidebar-open')
            );
        } else {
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

        sidebar.querySelectorAll('.menu-item').forEach(function (menu) {
            menu.addEventListener('click', function () {
                if (isMobile()) {
                    closeSidebarMobile();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (!isMobile()) {
                sidebar.classList.remove('sidebar-open');
                layout.classList.remove('mobile-sidebar-open');
            } else {
                layout.classList.remove('sidebar-collapsed');
            }
        });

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


    // =====================================
    // FILTER STATUS ARSIP
    // =====================================

    const filterWrapper = document.getElementById('filterWrapper');
    const filterBtn = document.getElementById('filterBtn');
    const filterDropdown = document.getElementById('filterDropdown');

    const filterOptions = document.querySelectorAll('.filter-option');

    const tableRows = document.querySelectorAll(
        '#historyTableBody tr[data-status]'
    );

    const filterEmptyRow = document.getElementById('filterEmptyRow');
    const filterEmptyMessage = document.getElementById(
        'filterEmptyMessage'
    );

    const namaStatus = {
    semua: 'Semua',
    menunggu: 'Menunggu',
    'melakukan pengecekan': 'Melakukan Pengecekan',
    selesai: 'Selesai',
    ditolak: 'Ditolak'
};

    // BUKA / TUTUP DROPDOWN
    function toggleFilterDropdown() {
        if (!filterDropdown || !filterBtn) return;

        const isOpen = filterDropdown.classList.toggle('show');

        filterBtn.classList.toggle('active', isOpen);
        filterBtn.setAttribute('aria-expanded', isOpen);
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

    // Jika memang belum ada data sama sekali,
    // gunakan pesan kosong dari Blade saja.
    if (tableRows.length === 0) {

        filterEmptyRow.style.display = 'none';

    } else {

        const showEmpty = visibleCount === 0;

        filterEmptyRow.style.display = showEmpty
            ? 'table-row'
            : 'none';

        if (filterEmptyMessage) {

            if (status === 'semua') {
                filterEmptyMessage.textContent =
                    'Belum ada riwayat pengaduan.';
            } else {
                const statusText =
                    namaStatus[status] || status;

                filterEmptyMessage.textContent =
                    'Belum ada pengaduan dengan status ' +
                    statusText + '.';
            }
        }
    }
}


        // UPDATE IKON CENTANG

        filterOptions.forEach(function (option) {

            const active =
                option.dataset.filter === status;

            option.classList.toggle('active', active);

            option.setAttribute(
                'aria-pressed',
                active ? 'true' : 'false'
            );
        });
    }

    // EVENT FILTER

    if (filterBtn && filterDropdown) {

        filterBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleFilterDropdown();
        });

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


    // =====================================
    // ALERT SUKSES
    // =====================================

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
// NOTIFIKASI MAHASISWA
// =====================================

const notificationWrapper = document.getElementById('notificationWrapper');
const notificationBtn = document.getElementById('notificationBtn');
const notificationDropdown = document.getElementById('notificationDropdown');
const notificationCount = document.getElementById('notificationCount');

if (notificationWrapper && notificationBtn && notificationDropdown) {

    // Penyimpanan dibedakan berdasarkan akun mahasiswa
    const userId = notificationWrapper.dataset.userId;
    const storageKey = 'sifak_notifikasi_dibaca_' + userId;

    const notificationItems = notificationDropdown.querySelectorAll(
        '.notification-item'
    );

    // Ambil daftar notifikasi yang sudah dibaca
    function getReadNotifications() {
        try {
            return JSON.parse(localStorage.getItem(storageKey)) || [];
        } catch (error) {
            return [];
        }
    }

    // Simpan notifikasi yang sudah dibaca
    function saveReadNotifications(readIds) {
        localStorage.setItem(storageKey, JSON.stringify(readIds));
    }

    // Perbarui jumlah notifikasi
    function updateNotificationCount() {
        const remaining = notificationDropdown.querySelectorAll(
            '.notification-item:not([hidden])'
        ).length;

        if (notificationCount) {
            notificationCount.textContent = remaining;
            notificationCount.style.display =
                remaining > 0 ? 'flex' : 'none';
        }

        // Tampilkan pesan jika semua notifikasi sudah dibaca
        let emptyMessage = notificationDropdown.querySelector(
            '.notification-empty'
        );

        if (remaining === 0) {
            if (!emptyMessage) {
                emptyMessage = document.createElement('div');
                emptyMessage.className = 'notification-empty';
                emptyMessage.textContent = 'Tidak ada notifikasi baru.';
                notificationDropdown.appendChild(emptyMessage);
            }
        } else if (emptyMessage) {
            emptyMessage.remove();
        }
    }

    // Sembunyikan notifikasi yang sudah pernah dibaca
    const readIds = getReadNotifications();

    notificationItems.forEach(function (item) {
        const notificationId = item.dataset.notificationId;

        if (readIds.includes(notificationId)) {
            item.hidden = true;
        }

        // Ketika notifikasi diklik
        item.addEventListener('click', function () {
            const currentReadIds = getReadNotifications();

            if (!currentReadIds.includes(notificationId)) {
                currentReadIds.push(notificationId);
                saveReadNotifications(currentReadIds);
            }

            item.hidden = true;
            updateNotificationCount();
        });
    });

    // Hitung jumlah awal
    updateNotificationCount();

    // Buka / tutup dropdown
    function toggleNotification() {
        const isOpen = notificationDropdown.classList.toggle('show');

        notificationBtn.classList.toggle('active', isOpen);
        notificationBtn.setAttribute('aria-expanded', isOpen);
    }

    function closeNotification() {
        notificationDropdown.classList.remove('show');
        notificationBtn.classList.remove('active');
        notificationBtn.setAttribute('aria-expanded', 'false');
    }

    notificationBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        toggleNotification();
    });

    // Tutup ketika klik di luar dropdown
    document.addEventListener('click', function (event) {
        if (!notificationWrapper.contains(event.target)) {
            closeNotification();
        }
    });
}

    // =====================================
    // ESCAPE KEY
    // =====================================

   document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

        closeFilterDropdown();
        closeFotoModal();
        closeNotification();

        if (isMobile()) {
            closeSidebarMobile();
        }
    }
});

});