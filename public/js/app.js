// =========================
// SIDEBAR BUKA-TUTUP
// =========================
document.addEventListener('DOMContentLoaded', function () {
    const layout = document.querySelector('.sifak-layout');
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');

    if (!layout || !sidebar || !toggle) return;

    const isMobile = () => window.innerWidth <= 768;

    function closeSidebarMobile() {
        sidebar.classList.remove('sidebar-open');
        layout.classList.remove('mobile-sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        if (isMobile()) {
            sidebar.classList.toggle('sidebar-open');
            layout.classList.toggle('mobile-sidebar-open');
            toggle.setAttribute('aria-expanded', sidebar.classList.contains('sidebar-open'));
        } else {
            layout.classList.toggle('sidebar-collapsed');
            toggle.setAttribute('aria-expanded', !layout.classList.contains('sidebar-collapsed'));
        }
    });

    // Layar kecil: tutup sidebar saat menu dipilih
    sidebar.querySelectorAll('.menu-item').forEach(function (menu) {
        menu.addEventListener('click', function () {
            if (isMobile()) closeSidebarMobile();
        });
    });

    // Layar kecil: klik area gelap di luar sidebar menutupnya
    layout.addEventListener('click', function (e) {
        if (
            isMobile() &&
            layout.classList.contains('mobile-sidebar-open') &&
            !sidebar.contains(e.target) &&
            !toggle.contains(e.target)
        ) {
            closeSidebarMobile();
        }
    });

    // Ukuran layar berubah: rapikan status sidebar
    window.addEventListener('resize', function () {
        if (isMobile()) {
            layout.classList.remove('sidebar-collapsed');
        } else {
            closeSidebarMobile();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isMobile()) closeSidebarMobile();
    });
});


// =========================
// POPUP (modal)
// =========================
function openModal(id, btn = null) {
    const modal = document.getElementById(id);

    if (!modal) return;

    const form = modal.querySelector('form');

    if (btn && form) {
        form.reset();

        if (btn.dataset.action) {
            form.action = btn.dataset.action;
        }

        if (form.elements.role) {
            form.elements.role.readOnly =
                btn.dataset.lockRole === '1';
        }

        if (btn.dataset.values) {
            const values = JSON.parse(btn.dataset.values);

            Object.keys(values).forEach(key => {
                if (form.elements[key]) {
                    form.elements[key].value = values[key];
                }
            });
        }
    }

    // Popup foto: isi gambar dari atribut data-foto
    if (btn && btn.dataset.foto) {
        const img = modal.querySelector('img');

        if (img) {
            img.src = btn.dataset.foto;
        }
    }

    modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.remove('open');
    }
}

// Hubungkan semua tombol buka dan tutup modal
document.addEventListener('click', function (e) {
    // Klik area gelap di luar kotak popup = tutup
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('open');
        return;
    }

    const openButton = e.target.closest('[data-open-modal]');

    if (openButton) {
        openModal(openButton.dataset.openModal, openButton);
        return;
    }

    const closeButton = e.target.closest('[data-close-modal]');

    if (closeButton) {
        closeModal(closeButton.dataset.closeModal);
    }
});

// Tutup modal dengan tombol Escape
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal.open').forEach(modal => {
            modal.classList.remove('open');
        });
    }
});

// Konfirmasi sebelum menghapus data
document.addEventListener('submit', function (e) {
    const form = e.target;

    if (form.matches('form[data-confirm]')) {
        const pesan = form.dataset.confirm;

        if (!confirm(pesan)) {
            e.preventDefault();
        }
    }
});