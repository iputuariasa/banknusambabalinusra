window.bukaEditor = async function (el, wire, properti) {
    const [{ default: Quill }] = await Promise.all([
        import('quill'),
        import('quill/dist/quill.snow.css'),
    ]);

    // Ikon tombol Tabel
    Quill.import('ui/icons').tabel =
        '<svg viewBox="0 0 18 18"><rect class="ql-stroke" fill="none" height="12" width="14" x="2" y="3"></rect>' +
        '<line class="ql-stroke" x1="2" x2="16" y1="9" y2="9"></line>' +
        '<line class="ql-stroke" x1="7" x2="7" y1="3" y2="15"></line>' +
        '<line class="ql-stroke" x1="12" x2="12" y1="3" y2="15"></line></svg>';

    const wadah = el.querySelector('[data-editor]');
    const urlUnggah = el.dataset.unggah;
    let quill;

    const pilihGambar = () => {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/png,image/jpeg,image/webp';

        input.onchange = async () => {
            const file = input.files[0];
            if (!file) return;

            const data = new FormData();
            data.append('gambar', file);

            const res = await fetch(urlUnggah, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: data,
            });

            if (!res.ok) {
                alert('Gambar gagal diunggah. Pastikan formatnya JPG, PNG, atau WebP dan ukurannya maksimal 4 MB.');
                return;
            }

            const { url } = await res.json();
            const range = quill.getSelection(true);
            quill.insertEmbed(range.index, 'image', url, 'user');
            quill.setSelection(range.index + 1);
        };

        input.click();
    };

    quill = new Quill(wadah, {
        theme: 'snow',
        placeholder: 'Tulis deskripsi produk di sini...',
        modules: {
            table: true,
            toolbar: {
                container: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }],
                    [{ align: [] }],
                    ['blockquote', 'link', 'image', 'tabel'],
                    ['clean'],
                ],
                handlers: {
                    image: pilihGambar,
                    tabel() {
                        quill.focus();
                        quill.getModule('table').insertTable(3, 3);
                    },
                },
            },
        },
    });

    // Menu tabel: muncul hanya saat kursor berada di dalam tabel
    const bar = document.createElement('div');
    bar.className = 'ql-tabel-bar';
    bar.hidden = true;

    [
        ['+ Baris atas', 'insertRowAbove'],
        ['+ Baris bawah', 'insertRowBelow'],
        ['+ Kolom kiri', 'insertColumnLeft'],
        ['+ Kolom kanan', 'insertColumnRight'],
        ['− Baris', 'deleteRow'],
        ['− Kolom', 'deleteColumn'],
        ['Hapus tabel', 'deleteTable'],
    ].forEach(([label, metode]) => {
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.textContent = label;
        tombol.addEventListener('mousedown', (e) => e.preventDefault());
        tombol.addEventListener('click', () => quill.getModule('table')[metode]());
        bar.appendChild(tombol);
    });

    quill.container.before(bar);

    quill.on('editor-change', () => {
        let didalamTabel = false;
        try {
            const range = quill.getSelection();
            if (range) {
                const [tabel] = quill.getModule('table').getTable(range);
                didalamTabel = !!tabel;
            }
        } catch (e) {
            didalamTabel = false;
        }
        bar.hidden = !didalamTabel;
    });

    const awal = wire[properti] ?? '';
    if (awal) quill.clipboard.dangerouslyPasteHTML(awal);

    quill.on('text-change', () => {
        const kosong = quill.getText().trim().length === 0
            && !quill.root.querySelector('img')
            && !quill.root.querySelector('table');
        wire.$set(properti, kosong ? '' : quill.getSemanticHTML(), false);
    });
};

// ===== Peta (Leaflet + OpenStreetMap) =====
const OSM = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const OSM_ATTR = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';
const TITIK_AWAL = [-8.65, 115.2]; // Bali

async function muatLeaflet() {
    const [mod] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);
    return mod.default ?? mod;
}

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
));

const ikonPin = (L, jenis) => L.divIcon({
    className: 'pin-kantor',
    html: `<span class="pin pin-${esc(jenis)}"></span>`,
    iconSize: [32, 45],
    iconAnchor: [16, 45],
    popupAnchor: [0, -42],
});

// Halaman publik: peta jaringan kantor
window.jaringanKantor = (data) => {
    let L;
    let peta;
    const penanda = {};

    const isiPopup = (k) => `
        <div>
            <p class="pop-jenis">${esc(k.label)}</p>
            <p class="pop-nama">${esc(k.nama)}</p>
            ${k.alamat ? `<p class="pop-teks">${esc(k.alamat)}</p>` : ''}
            ${k.telepon ? `<p class="pop-teks">${esc(k.telepon)}</p>` : ''}
            <a class="pop-arah" href="${esc(k.arah)}" target="_blank" rel="noopener">Petunjuk arah &rarr;</a>
        </div>`;

    return {
        filter: 'semua',

        async init() {
            if (!this.$refs.peta) return;

            L = await muatLeaflet();

            peta = L.map(this.$refs.peta, { scrollWheelZoom: false, zoomControl: false }).setView(TITIK_AWAL, 9);
            L.control.zoom({ position: 'topright' }).addTo(peta);
            L.tileLayer(OSM, { maxZoom: 19, attribution: OSM_ATTR }).addTo(peta);

            // Scroll mouse baru memperbesar peta setelah peta diklik
            peta.on('click', () => peta.scrollWheelZoom.enable());
            peta.on('mouseout', () => peta.scrollWheelZoom.disable());

            data.forEach((k) => {
                const marker = L.marker([k.lat, k.lng], { icon: ikonPin(L, k.jenis), title: k.nama })
                    .bindPopup(isiPopup(k), { maxWidth: 260 });
                penanda[k.id] = { marker, jenis: k.jenis };
            });

            this.$watch('filter', () => this.terapkan());
            this.terapkan();
            setTimeout(() => peta.invalidateSize(), 200);
        },

        terapkan() {
            const terlihat = [];

            Object.values(penanda).forEach(({ marker, jenis }) => {
                if (this.filter === 'semua' || this.filter === jenis) {
                    marker.addTo(peta);
                    terlihat.push(marker.getLatLng());
                } else {
                    marker.remove();
                }
            });

            if (terlihat.length === 1) {
                peta.setView(terlihat[0], 15);
            } else if (terlihat.length > 1) {
                peta.fitBounds(L.latLngBounds(terlihat), { padding: [60, 60], maxZoom: 15 });
            }
        },

        fokus(id) {
            const p = penanda[id];
            if (!p) return;

            peta.flyTo(p.marker.getLatLng(), 16, { duration: 0.8 });
            p.marker.openPopup();
            this.$refs.peta.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },
    };
};

// Admin: pemilih lokasi (klik peta, geser pin, atau cari alamat)
window.pemilihLokasi = ($wire) => {
    let L;
    let peta;
    let pin = null;

    return {
        cari: '',
        mencari: false,
        pesanCari: '',

        async init() {
            L = await muatLeaflet();

            const la = parseFloat($wire.latitude);
            const lo = parseFloat($wire.longitude);
            const ada = !isNaN(la) && !isNaN(lo);

            peta = L.map(this.$refs.peta).setView(ada ? [la, lo] : TITIK_AWAL, ada ? 16 : 9);
            L.tileLayer(OSM, { maxZoom: 19, attribution: OSM_ATTR }).addTo(peta);

            if (ada) this.setTitik(la, lo);

            peta.on('click', (e) => this.setTitik(e.latlng.lat, e.latlng.lng));
            setTimeout(() => peta.invalidateSize(), 200);
        },

        setTitik(lat, lng, zoom = false) {
            const la = Number(lat.toFixed(7));
            const lo = Number(lng.toFixed(7));

            if (!pin) {
                pin = L.marker([la, lo], { draggable: true, icon: ikonPin(L, 'cabang') }).addTo(peta);
                pin.on('dragend', () => {
                    const p = pin.getLatLng();
                    this.setTitik(p.lat, p.lng);
                });
            } else {
                pin.setLatLng([la, lo]);
            }

            $wire.$set('latitude', String(la), false);
            $wire.$set('longitude', String(lo), false);

            if (zoom) peta.setView([la, lo], 17);
        },

        // Dipanggil saat angka koordinat diketik manual
        geser() {
            const la = parseFloat($wire.latitude);
            const lo = parseFloat($wire.longitude);
            if (!isNaN(la) && !isNaN(lo)) this.setTitik(la, lo, true);
        },

        async cariAlamat() {
            if (!this.cari.trim()) return;

            this.mencari = true;
            this.pesanCari = '';

            try {
                const res = await fetch(
                    'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=id&q=' + encodeURIComponent(this.cari),
                    { headers: { 'Accept-Language': 'id' } },
                );
                const hasil = await res.json();

                if (!hasil.length) {
                    this.pesanCari = 'Alamat tidak ditemukan. Coba kata kunci lain, atau klik langsung di peta.';
                } else {
                    this.setTitik(parseFloat(hasil[0].lat), parseFloat(hasil[0].lon), true);
                }
            } catch (e) {
                this.pesanCari = 'Pencarian gagal. Klik langsung di peta untuk menaruh pin.';
            }

            this.mencari = false;
        },
    };
};

// Halaman publik: penyaringan Laporan Publikasi
window.laporanPublik = (data) => ({
    kategori: 'semua',
    tahun: 'semua',
    cari: '',

    tampil(id) {
        const d = data.find((x) => x.id === id);
        if (!d) return false;

        const kunci = this.cari.trim().toLowerCase();

        return (this.kategori === 'semua' || d.k === this.kategori)
            && (this.tahun === 'semua' || d.t === this.tahun)
            && (kunci === '' || d.q.includes(kunci));
    },

    jumlahTahun(t) {
        return data.filter((d) => d.t === t && this.tampil(d.id)).length;
    },

    get jumlah() {
        return data.filter((d) => this.tampil(d.id)).length;
    },

    reset() {
        this.kategori = 'semua';
        this.tahun = 'semua';
        this.cari = '';
    },
});

// Papan tanda tangan (formulir pengaduan)
window.padTtd = ($wire) => {
    let kanvas;
    let ctx;
    let menggambar = false;

    const titik = (e) => {
        const r = kanvas.getBoundingClientRect();
        return [e.clientX - r.left, e.clientY - r.top];
    };

    return {
        kosong: true,

        init() {
            kanvas = this.$refs.kanvas;

            const rasio = window.devicePixelRatio || 1;
            kanvas.width = kanvas.clientWidth * rasio;
            kanvas.height = kanvas.clientHeight * rasio;

            ctx = kanvas.getContext('2d');
            ctx.scale(rasio, rasio);
            ctx.lineWidth = 2.2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#0b3b5c';
        },

        mulai(e) {
            e.preventDefault();
            kanvas.setPointerCapture(e.pointerId);
            menggambar = true;

            const [x, y] = titik(e);
            ctx.beginPath();
            ctx.moveTo(x, y);
            ctx.lineTo(x + 0.01, y + 0.01);
            ctx.stroke();
        },

        gerak(e) {
            if (!menggambar) return;

            const [x, y] = titik(e);
            ctx.lineTo(x, y);
            ctx.stroke();
        },

        selesai() {
            if (!menggambar) return;

            menggambar = false;
            this.kosong = false;
            $wire.$set('tandaTangan', kanvas.toDataURL('image/png'), false);
        },

        hapus() {
            ctx.clearRect(0, 0, kanvas.clientWidth, kanvas.clientHeight);
            this.kosong = true;
            $wire.$set('tandaTangan', '', false);
        },
    };
};

// ===== Animasi muncul saat di-scroll =====
function aktifkanReveal() {
    const elemen = document.querySelectorAll('[data-reveal]:not(.is-in)');
    if (!elemen.length) return;

    if (!('IntersectionObserver' in window)) {
        elemen.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const pengamat = new IntersectionObserver((daftar) => {
        daftar.forEach((entri) => {
            if (entri.isIntersecting) {
                entri.target.classList.add('is-in');
                pengamat.unobserve(entri.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    elemen.forEach((el) => pengamat.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', aktifkanReveal);
} else {
    aktifkanReveal();
}
document.addEventListener('livewire:navigated', aktifkanReveal);

// ===== Cahaya yang mengikuti kursor =====
document.addEventListener('pointermove', (e) => {
    const kartu = e.target.closest?.('.spotlight');
    if (!kartu) return;

    const r = kartu.getBoundingClientRect();
    kartu.style.setProperty('--mx', `${e.clientX - r.left}px`);
    kartu.style.setProperty('--my', `${e.clientY - r.top}px`);
});

function initLangkah() {
    document.querySelectorAll('[data-langkah]').forEach((root) => {
        if (root.dataset.ready) return;
        root.dataset.ready = '1';

        const steps = [...root.querySelectorAll('.lp-step')];
        const showAll = () => steps.forEach((s) => s.classList.add('is-in', 'is-active'));

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return showAll();
        }

        const setCurrent = () => {
            const aktif = steps.filter((s) => s.classList.contains('is-active'));
            steps.forEach((s) => s.classList.remove('is-current'));
            aktif.at(-1)?.classList.add('is-current');
        };

        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (!e.isIntersecting) return;
                e.target.classList.add('is-in', 'is-active');
                io.unobserve(e.target);
            });
            setCurrent();
        }, { threshold: 0.35 });

        steps.forEach((s) => io.observe(s));
    });
}

document.addEventListener('DOMContentLoaded', initLangkah);
document.addEventListener('livewire:navigated', initLangkah);

function initMitra() {
    document.querySelectorAll('[data-mitra]').forEach((root) => {
        if (root.dataset.ready) return;
        root.dataset.ready = '1';

        const items = root.querySelectorAll('.mt-drop');
        const showAll = () => items.forEach((el) => el.classList.add('is-in'));

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return showAll();
        }

        const io = new IntersectionObserver(([e]) => {
            if (!e.isIntersecting) return;
            showAll();
            io.disconnect();
        }, { threshold: 0.25 });

        io.observe(root);
    });
}

document.addEventListener('DOMContentLoaded', initMitra);
document.addEventListener('livewire:navigated', initMitra);