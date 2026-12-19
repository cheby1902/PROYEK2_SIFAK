
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // TOGGLE SIDEBAR DESKTOP & MOBILE
    // =====================================

    const layout = document.getElementById('sifakLayout');
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');

    function isMobile() {
        return window.innerWidth <= 768;
    }

    function closeSidebarMobile() {
        if (!layout || !toggle) return;

        layout.classList.remove('mobile-sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    function updateSidebarState() {
        if (!layout || !toggle) return;

        if (isMobile()) {
            layout.classList.remove('sidebar-hidden');

            const isOpen = layout.classList.contains(
                'mobile-sidebar-open'
            );

            toggle.setAttribute('aria-expanded', isOpen);

        } else {
            layout.classList.remove('mobile-sidebar-open');

            const isHidden = layout.classList.contains(
                'sidebar-hidden'
            );

            toggle.setAttribute('aria-expanded', !isHidden);
        }
    }

    if (layout && sidebar && toggle) {

        updateSidebarState();

        toggle.addEventListener('click', function () {

            if (isMobile()) {

                layout.classList.toggle('mobile-sidebar-open');

                const isOpen = layout.classList.contains(
                    'mobile-sidebar-open'
                );

                toggle.setAttribute('aria-expanded', isOpen);

            } else {

                layout.classList.toggle('sidebar-hidden');

                const isHidden = layout.classList.contains(
                    'sidebar-hidden'
                );

                toggle.setAttribute('aria-expanded', !isHidden);
            }
        });

        // Tutup sidebar ketika klik di luar
        document.addEventListener('click', function (event) {

            if (
                isMobile() &&
                layout.classList.contains('mobile-sidebar-open') &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target)
            ) {
                closeSidebarMobile();
            }
        });

        // Perubahan ukuran layar
        window.addEventListener('resize', updateSidebarState);
    }


    // =====================================
    // PREVIEW FOTO
    // =====================================

    const input = document.getElementById('foto');
    const text = document.getElementById('uploadText');
    const preview = document.getElementById('uploadPreview');

    let previewURL = null;

    if (input && text && preview) {

        input.addEventListener('change', function () {

            const file = input.files[0];

            if (!file) {

                text.textContent = 'Klik untuk mengunggah foto';

                preview.style.display = 'none';
                preview.removeAttribute('src');

                if (previewURL) {
                    URL.revokeObjectURL(previewURL);
                    previewURL = null;
                }

                return;
            }

            if (previewURL) {
                URL.revokeObjectURL(previewURL);
            }

            text.textContent = file.name;

            previewURL = URL.createObjectURL(file);
            preview.src = previewURL;
            preview.style.display = 'block';
        });
    }


    // =====================================
    // DROPDOWN GEDUNG DAN RUANGAN
    // =====================================

    const gedungSelect = document.getElementById('gedung');
    const ruanganSelect = document.getElementById('ruangan');
    const detailLokasi = document.getElementById('detail_lokasi');
    const lokasiInput = document.getElementById('lokasi');
    const idLokasiInput = document.getElementById('id_lokasi');
    const formPengaduan = document.querySelector('.form-pengaduan');

    if (
        gedungSelect &&
        ruanganSelect &&
        lokasiInput &&
        idLokasiInput
    ) {

        const ruanganPerGedung = window.DAFTAR_RUANGAN || {};

        function updateRuangan() {

            const gedung = gedungSelect.value;

            ruanganSelect.innerHTML = '';

            idLokasiInput.value = '';
            lokasiInput.value = '';

            const placeholder = document.createElement('option');

            placeholder.value = '';
            placeholder.textContent = 'Pilih Ruangan';
            placeholder.selected = true;
            placeholder.disabled = true;

            ruanganSelect.appendChild(placeholder);

            if (!gedung) {

                ruanganSelect.disabled = true;

                placeholder.textContent =
                    'Pilih Gedung Terlebih Dahulu';

                return;
            }

            const daftarRuangan = ruanganPerGedung[gedung] || [];

            if (daftarRuangan.length === 0) {

                ruanganSelect.disabled = true;

                placeholder.textContent = 'Belum ada ruangan';

                return;
            }

            ruanganSelect.disabled = false;

            daftarRuangan.forEach(function (ruangan) {

                const option = document.createElement('option');

                option.value = ruangan.id;
                option.textContent = ruangan.nama;

                ruanganSelect.appendChild(option);
            });
        }

        gedungSelect.addEventListener('change', updateRuangan);

        ruanganSelect.addEventListener('change', function () {
            idLokasiInput.value = ruanganSelect.value;
        });

        if (formPengaduan) {

            formPengaduan.addEventListener('submit', function (event) {

                const gedung = gedungSelect.value;
                const ruanganId = ruanganSelect.value;

                const ruanganNama =
                    ruanganSelect.options[
                        ruanganSelect.selectedIndex
                    ]?.textContent || '';

                const detail = detailLokasi
                    ? detailLokasi.value.trim()
                    : '';

                if (!gedung || !ruanganId) {

                    event.preventDefault();

                    alert(
                        'Silakan pilih gedung dan ruangan terlebih dahulu.'
                    );

                    return;
                }

                idLokasiInput.value = ruanganId;

                let lokasi = `${gedung} - ${ruanganNama}`;

                if (detail) {
                    lokasi += ` - ${detail}`;
                }

                lokasiInput.value = lokasi;
            });
        }
    }


    // =====================================
    // NOTIFIKASI MAHASISWA
    // =====================================

    const notificationWrapper =
        document.getElementById('notificationWrapper');

    const notificationBtn =
        document.getElementById('notificationBtn');

    const notificationDropdown =
        document.getElementById('notificationDropdown');

    const notificationCount =
        document.getElementById('notificationCount');

    function closeNotification() {

        if (!notificationDropdown || !notificationBtn) return;

        notificationDropdown.classList.remove('show');
        notificationBtn.classList.remove('active');

        notificationBtn.setAttribute('aria-expanded', 'false');
    }

    if (
        notificationWrapper &&
        notificationBtn &&
        notificationDropdown
    ) {

        const userId = notificationWrapper.dataset.userId;

        const storageKey =
            'sifak_notifikasi_dibaca_' + userId;

        const notificationItems =
            notificationDropdown.querySelectorAll(
                '.notification-item'
            );

        function getReadNotifications() {

            try {
                return JSON.parse(
                    localStorage.getItem(storageKey)
                ) || [];

            } catch (error) {
                return [];
            }
        }

        function saveReadNotifications(readIds) {

            localStorage.setItem(
                storageKey,
                JSON.stringify(readIds)
            );
        }

        function updateNotificationCount() {

            const remaining =
                notificationDropdown.querySelectorAll(
                    '.notification-item:not([hidden])'
                ).length;

            if (notificationCount) {

                notificationCount.textContent = remaining;

                notificationCount.style.display =
                    remaining > 0 ? 'flex' : 'none';
            }

            let emptyMessage =
                notificationDropdown.querySelector(
                    '.notification-empty'
                );

            if (remaining === 0) {

                if (!emptyMessage) {

                    emptyMessage = document.createElement('div');

                    emptyMessage.className = 'notification-empty';

                    emptyMessage.textContent =
                        'Tidak ada notifikasi baru.';

                    notificationDropdown.appendChild(emptyMessage);
                }

            } else if (emptyMessage) {
                emptyMessage.remove();
            }
        }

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

        function toggleNotification() {

            const isOpen =
                notificationDropdown.classList.toggle('show');

            notificationBtn.classList.toggle('active', isOpen);

            notificationBtn.setAttribute(
                'aria-expanded',
                isOpen
            );
        }

        notificationBtn.addEventListener('click', function (event) {

            event.stopPropagation();

            toggleNotification();
        });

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

            closeNotification();

            if (isMobile()) {
                closeSidebarMobile();
            }
        }
    });

});
