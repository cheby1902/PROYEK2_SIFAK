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

// =====================================
// FILTER STATUS (dashboard sarpras & akademik)
// =====================================
document.addEventListener('DOMContentLoaded', function () {
    const wrapper  = document.getElementById('filterWrapper');
    const btn      = document.getElementById('filterBtn');
    const dropdown = document.getElementById('filterDropdown');
    const tbody    = document.getElementById('historyTableBody');
    if (!wrapper || !btn || !dropdown || !tbody) return;

    const options  = dropdown.querySelectorAll('.filter-option');
    const rows     = tbody.querySelectorAll('tr[data-status]');
    const emptyRow = document.getElementById('filterEmptyRow');
    const emptyMsg = document.getElementById('filterEmptyMessage');

    function setOpen(open) {
        dropdown.classList.toggle('show', open);
        btn.classList.toggle('active', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function applyFilter(status) {
        let visible = 0;
        let label = 'Semua';

        rows.forEach(function (row) {
            const show = status === 'semua' || row.dataset.status === status;
            row.classList.toggle('filter-hidden', !show);
            if (show) visible++;
        });

        options.forEach(function (opt) {
            const active = opt.dataset.filter === status;
            opt.classList.toggle('active', active);
            opt.setAttribute('aria-pressed', active ? 'true' : 'false');
            if (active) label = opt.textContent.trim();
        });

        if (emptyRow) {
            emptyRow.style.display = (rows.length > 0 && visible === 0) ? 'table-row' : 'none';
            if (emptyMsg) emptyMsg.textContent = 'Belum ada pengaduan dengan status ' + label + '.';
        }
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        setOpen(!dropdown.classList.contains('show'));
    });

    options.forEach(function (opt) {
        opt.addEventListener('click', function () {
            applyFilter(opt.dataset.filter);
            setOpen(false);
        });
    });

    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });

    applyFilter('semua');
});

// =====================================
// FILTER AKADEMIK (buka-tutup dropdown)
// =====================================
document.addEventListener('DOMContentLoaded', function () {
    const wrappers = document.querySelectorAll('[data-filter-akademik]');
    if (!wrappers.length) return;

    function tutupSemua(kecuali) {
        wrappers.forEach(function (w) {
            if (w === kecuali) return;
            const btn = w.querySelector('.filter-btn');
            w.querySelector('.filter-dropdown').classList.remove('show');
            btn.classList.remove('active');
            btn.setAttribute('aria-expanded', 'false');
        });
    }

    wrappers.forEach(function (w) {
        const btn = w.querySelector('.filter-btn');
        const dropdown = w.querySelector('.filter-dropdown');

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const buka = !dropdown.classList.contains('show');
            tutupSemua(w);
            dropdown.classList.toggle('show', buka);
            btn.classList.toggle('active', buka);
            btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (e) {
        const diDalam = Array.from(wrappers).some(function (w) {
            return w.contains(e.target);
        });
        if (!diDalam) tutupSemua(null);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupSemua(null);
    });
});