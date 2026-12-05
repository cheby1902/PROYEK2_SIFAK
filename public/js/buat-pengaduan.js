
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


// =====================================
// DROPDOWN GEDUNG DAN RUANGAN
// (data diambil dari tabel lokasi lewat window.DAFTAR_RUANGAN)
// =====================================

const gedungSelect = document.getElementById('gedung');
const ruanganSelect = document.getElementById('ruangan');
const detailLokasi = document.getElementById('detail_lokasi');
const lokasiInput = document.getElementById('lokasi');
const formPengaduan = document.querySelector('.form-pengaduan');

if (gedungSelect && ruanganSelect && lokasiInput) {

    const ruanganPerGedung = window.DAFTAR_RUANGAN || {};

    // Fungsi mengubah pilihan ruangan
    function updateRuangan() {

        const gedung = gedungSelect.value;

        ruanganSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Pilih Ruangan';
        placeholder.selected = true;
        placeholder.disabled = true;

        ruanganSelect.appendChild(placeholder);

        if (!gedung) {
            ruanganSelect.disabled = true;
            placeholder.textContent = 'Pilih Gedung Terlebih Dahulu';
            return;
        }

        ruanganSelect.disabled = false;

        let daftarRuangan = ruanganPerGedung[gedung] || [];

        // Gedung baru yang belum punya ruangan tetap bisa dipilih
        if (daftarRuangan.length === 0) {
            daftarRuangan = ['Area umum/tidak ada nomor ruangan'];
        }

        daftarRuangan.forEach(function (ruangan) {
            const option = document.createElement('option');
            option.value = ruangan;
            option.textContent = ruangan;
            ruanganSelect.appendChild(option);
        });
    }

    gedungSelect.addEventListener('change', updateRuangan);

    // Gabungkan gedung, ruangan, dan detail lokasi
    if (formPengaduan) {
        formPengaduan.addEventListener('submit', function (event) {

            const gedung = gedungSelect.value;
            const ruangan = ruanganSelect.value;
            const detail = detailLokasi ? detailLokasi.value.trim() : '';

            if (!gedung || !ruangan) {
                event.preventDefault();
                alert('Silakan pilih gedung dan ruangan terlebih dahulu.');
                return;
            }

            let lokasi = `${gedung} - ${ruangan}`;

            if (detail) {
                lokasi += ` - ${detail}`;
            }

            lokasiInput.value = lokasi;
        });
    }
}