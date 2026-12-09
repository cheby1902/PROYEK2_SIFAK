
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
// Data dari tabel lokasi
// =====================================

const gedungSelect = document.getElementById('gedung');
const ruanganSelect = document.getElementById('ruangan');
const detailLokasi = document.getElementById('detail_lokasi');
const lokasiInput = document.getElementById('lokasi');
const idLokasiInput = document.getElementById('id_lokasi');
const formPengaduan = document.querySelector('.form-pengaduan');

if (gedungSelect && ruanganSelect && lokasiInput && idLokasiInput) {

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
            placeholder.textContent = 'Pilih Gedung Terlebih Dahulu';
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
                ruanganSelect.options[ruanganSelect.selectedIndex]?.textContent || '';

            const detail = detailLokasi
                ? detailLokasi.value.trim()
                : '';

            if (!gedung || !ruanganId) {
                event.preventDefault();
                alert('Silakan pilih gedung dan ruangan terlebih dahulu.');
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
