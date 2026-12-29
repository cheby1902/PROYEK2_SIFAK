
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // SIDEBAR TOGGLE
    // =====================================

    const layout = document.getElementById('sifakLayout');
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    function isMobile() {
        return window.innerWidth <= 768;
    }

    function toggleSidebar() {
        if (!layout || !sidebar || !sidebarToggle) return;

        if (isMobile()) {
            sidebar.classList.toggle('sidebar-open');
            layout.classList.toggle('mobile-sidebar-open');

            sidebarToggle.setAttribute(
                'aria-expanded',
                sidebar.classList.contains('sidebar-open') ? 'true' : 'false'
            );

        } else {
            layout.classList.toggle('sidebar-collapsed');

            sidebarToggle.setAttribute(
                'aria-expanded',
                layout.classList.contains('sidebar-collapsed') ? 'false' : 'true'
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

            if (isMobile()) {
                layout.classList.remove('sidebar-collapsed');
            } else {
                sidebar.classList.remove('sidebar-open');
                layout.classList.remove('mobile-sidebar-open');

                sidebarToggle.setAttribute('aria-expanded', 'true');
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
    // FILTER STATUS DASHBOARD
    // =====================================

    const filterWrapper = document.getElementById('filterWrapper');
    const filterBtn = document.getElementById('filterBtn');
    const filterDropdown = document.getElementById('filterDropdown');

    const filterOptions = document.querySelectorAll('.filter-option');

    const tableBody = document.querySelector('.history-table tbody');

    const tableRows = document.querySelectorAll(
        '.history-table tbody tr[data-status]'
    );

    const namaStatus = {
        semua: 'Semua',
        menunggu: 'Menunggu',
        'melakukan pengecekan': 'Melakukan Pengecekan',
        diproses: 'Diproses'
    };

    let filterEmptyRow = document.getElementById('filterEmptyRow');

    // DROPDOWN FILTER
    function toggleFilterDropdown() {
        if (!filterDropdown || !filterBtn) return;

        const isOpen = filterDropdown.classList.toggle('show');

        filterBtn.classList.toggle('active', isOpen);
        filterBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        filterDropdown.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    }

    function closeFilterDropdown() {
        if (!filterDropdown || !filterBtn) return;

        filterDropdown.classList.remove('show');
        filterBtn.classList.remove('active');
        filterBtn.setAttribute('aria-expanded', 'false');
        filterDropdown.setAttribute('aria-hidden', 'true');
    }

    // PESAN KETIKA HASIL FILTER KOSONG
    function showFilterEmptyMessage(status) {

        if (!tableBody || tableRows.length === 0) return;

        if (!filterEmptyRow) {

            filterEmptyRow = document.createElement('tr');
            filterEmptyRow.id = 'filterEmptyRow';

            const cell = document.createElement('td');
            cell.colSpan = 9;
            cell.className = 'empty-data';

            const icon = document.createElement('div');
            icon.className = 'empty-icon';
            icon.textContent = '📋';

            const message = document.createElement('p');
            message.id = 'filterEmptyMessage';

            cell.appendChild(icon);
            cell.appendChild(message);
            filterEmptyRow.appendChild(cell);

            tableBody.appendChild(filterEmptyRow);
        }

        const message = document.getElementById('filterEmptyMessage');

        if (message) {

            if (status === 'semua') {
                message.textContent = 'Belum ada pengaduan.';
            } else {
                message.textContent =
                    'Belum ada pengaduan dengan status ' +
                    (namaStatus[status] || status) + '.';
            }
        }
    }

    // TERAPKAN FILTER STATUS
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

        // Tampilkan pesan jika tidak ada hasil
        if (visibleCount === 0 && tableRows.length > 0) {
            showFilterEmptyMessage(status);
        } else if (filterEmptyRow) {
            filterEmptyRow.remove();
            filterEmptyRow = null;
        }

        // Update pilihan aktif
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

        filterBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleFilterDropdown();
        });

        filterOptions.forEach(function (option) {

            option.addEventListener('click', function () {

                const selectedStatus = (
                    option.dataset.filter || 'semua'
                ).trim().toLowerCase();

                applyStatusFilter(selectedStatus);

                closeFilterDropdown();
            });
        });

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
    // PREVIEW FOTO PENGADUAN
    // =====================================

    const fotoModal = document.getElementById('fotoModal');
    const previewFoto = document.getElementById('previewFoto');
    const fotoModalClose = document.getElementById('fotoModalClose');

    // Fungsi menutup popup foto
    function closeFotoModal() {
        if (!fotoModal || !previewFoto) return;

        fotoModal.classList.remove('modal-active');
        fotoModal.setAttribute('aria-hidden', 'true');
        previewFoto.src = '';
    }

    // Event klik tombol Foto
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.foto-btn');

        if (!button) return;

        const foto = button.dataset.foto;

        if (!foto || !fotoModal || !previewFoto) return;

        previewFoto.src = foto;
        fotoModal.classList.add('modal-active');
        fotoModal.setAttribute('aria-hidden', 'false');
    });

    // Tombol tutup popup
    if (fotoModalClose) {
        fotoModalClose.addEventListener('click', closeFotoModal);
    }

    // Tutup popup jika klik area luar gambar
    if (fotoModal) {
        fotoModal.addEventListener('click', function (event) {
            if (event.target === fotoModal) {
                closeFotoModal();
            }
        });
    }

    // Tutup popup dengan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeFotoModal();
        }
    });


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

    // Fungsi dibuat di luar blok agar bisa dipanggil tombol Escape
    function closeNotification() {

        if (!notificationDropdown || !notificationBtn) return;

        notificationDropdown.classList.remove('show');
        notificationBtn.classList.remove('active');

        notificationBtn.setAttribute('aria-expanded', 'false');
        notificationDropdown.setAttribute('aria-hidden', 'true');
    }

    if (notificationWrapper && notificationBtn && notificationDropdown) {

        const userId = notificationWrapper.dataset.userId;
        const storageKey = 'sifak_notifikasi_dibaca_' + userId;

        const notificationItems = notificationDropdown.querySelectorAll(
            '.notification-item'
        );

        // AMBIL NOTIFIKASI YANG SUDAH DIBACA
        function getReadNotifications() {

            try {
                return JSON.parse(localStorage.getItem(storageKey)) || [];
            } catch (error) {
                return [];
            }
        }

        // SIMPAN NOTIFIKASI YANG SUDAH DIBACA
        function saveReadNotifications(readIds) {

            try {
                localStorage.setItem(
                    storageKey,
                    JSON.stringify(readIds)
                );
            } catch (error) {
                console.warn('Gagal menyimpan status notifikasi:', error);
            }
        }

        // UPDATE JUMLAH NOTIFIKASI
        function updateNotificationCount() {

            const remaining = notificationDropdown.querySelectorAll(
                '.notification-item:not([hidden])'
            ).length;

            if (notificationCount) {

                notificationCount.textContent = remaining;

                notificationCount.style.display =
                    remaining > 0 ? 'flex' : 'none';
            }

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

        // SEMBUNYIKAN NOTIFIKASI YANG SUDAH DIBACA
        const readIds = getReadNotifications();

        notificationItems.forEach(function (item) {

            const notificationId = item.dataset.notificationId;

            if (readIds.includes(notificationId)) {
                item.hidden = true;
            }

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

        updateNotificationCount();

        // BUKA / TUTUP NOTIFIKASI
        function toggleNotification() {

            const isOpen = notificationDropdown.classList.toggle('show');

            notificationBtn.classList.toggle('active', isOpen);

            notificationBtn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            notificationDropdown.setAttribute(
                'aria-hidden',
                isOpen ? 'false' : 'true'
            );
        }

        notificationBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleNotification();
        });

        // TUTUP JIKA KLIK DI LUAR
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
