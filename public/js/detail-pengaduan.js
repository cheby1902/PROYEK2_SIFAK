document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebar');
    var toggle = document.getElementById('sidebarToggle');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
        });
    }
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
