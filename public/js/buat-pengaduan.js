
document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // TOGGLE SIDEBAR
    // =========================
    const layout = document.getElementById('sifakLayout');
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');

    if (layout && sidebar && toggle) {
        toggle.addEventListener('click', function () {

            layout.classList.toggle('sidebar-hidden');

            const sidebarHidden = layout.classList.contains('sidebar-hidden');

            toggle.setAttribute('aria-expanded', !sidebarHidden);
        });
    }

    // =========================
    // PREVIEW FOTO
    // =========================
    const input = document.getElementById('foto');
    const text = document.getElementById('uploadText');
    const preview = document.getElementById('uploadPreview');

    let previewURL = null;

    if (input && text && preview) {

        input.addEventListener('change', function () {

            const file = input.files[0];

            // Jika file tidak dipilih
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

            // Hapus preview sebelumnya
            if (previewURL) {
                URL.revokeObjectURL(previewURL);
            }

            // Tampilkan nama file
            text.textContent = file.name;

            // Tampilkan preview
            previewURL = URL.createObjectURL(file);
            preview.src = previewURL;
            preview.style.display = 'block';
        });
    }

});
