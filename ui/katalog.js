(function () {
    'use strict';
    var $ = function (id) { return document.getElementById(id); };
    var rp = function (n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); };
    var pilih = {};
    var kategoriAktif = 'Semua';

    var P = {
        'Tenda': '<path d="M6 54 32 10l26 44z"/><path d="M32 10v44M32 54 22 54l10-22 10 22z"/>',
        'Perlengkapan Tidur': '<rect x="8" y="22" width="48" height="20" rx="10"/><path d="M20 22v20M44 22v20"/>',
        'Masak': '<path d="M12 28h40v18a8 8 0 0 1-8 8H20a8 8 0 0 1-8-8z"/><path d="M8 28h48M24 16c0-4 6-4 6-8M36 16c0-4 6-4 6-8"/>',
        'Tas': '<rect x="14" y="14" width="36" height="44" rx="10"/><path d="M24 14a8 8 0 0 1 16 0M22 38h20v12H22z"/>',
        'Penerangan': '<path d="M22 44V30a10 10 0 0 1 20 0v14z"/><path d="M26 52h12M32 8v6M10 22l5 3M54 22l-5 3"/>',
        'Perlengkapan Santai': '<path d="M16 8l6 28h22l6-28M22 36l-6 20M44 36l6 20M20 22h24"/>'
    };
    var DEFAULT = '<path d="M4 54 22 22l10 16 8-12 20 28z"/><circle cx="46" cy="14" r="5"/>';
    var CATATAN = {
        'Tenda': 'Cek rangka dan flysheet sebelum dibawa. Kapasitas sudah termasuk ruang tas.',
        'Perlengkapan Tidur': 'Jemur dulu sebelum dikembalikan supaya tidak apek.',
        'Masak': 'Gas dan bahan bakar dibeli sendiri. Kembalikan dalam keadaan bersih.',
        'Tas': 'Atur beban di pinggang, bukan di bahu, supaya tidak cepat pegal.',
        'Penerangan': 'Baterai sudah dicek. Bawa cadangan untuk jalur malam.',
        'Perlengkapan Santai': 'Ringan dan bisa dilipat, enak buat ngopi di tenda.'
    };
    var ikon = function (k) { return '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' + (P[k] || DEFAULT) + '</svg>'; };
    
    // ==========================================
    // INI BAGIAN YANG DIPAKSA: SELALU CARI ID.jpg
    // ==========================================
    var foto = function (a) {
        var alt = a.nama_alat.replace(/"/g, '');
        var cadangan = 'ui/ilustrasi/' + a.id_alat + '.svg';
        
        // Selalu panggil ui/foto/ID.jpg (misal: 11.jpg)
        var fileGambar = 'ui/foto/' + a.id_alat + '.jpg';
        
        return '<img src="' + fileGambar + '" alt="' + alt + '" loading="lazy" ' +
            'onerror="if(!this.dataset.t){this.dataset.t=1;this.src=\'' + cadangan + '\'}else{this.remove()}">';
    };
    // ==========================================

    var esc = function (s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; };

    function tersedia(a) { return Number(a.stok_tersedia) > 0; }

    function renderTab() {
        var kat = ['Semua'].concat(ALAT.map(function (a) { return a.kategori; }).filter(function (k, i, s) { return s.indexOf(k) === i; }));
        $('tab').innerHTML = kat.map(function (k) {
            return '<button type="button" data-k="' + esc(k) + '" class="' + (k === kategoriAktif ? 'aktif' : '') + '">' + esc(k) + '</button>';
        }).join('');
    }

    function renderGrid() {
        var q = $('cari').value.trim().toLowerCase();
        var daftar = ALAT.filter(function (a) {
            return (kategoriAktif === 'Semua' || a.kategori === kategoriAktif) && a.nama_alat.toLowerCase().indexOf(q) !== -1;
        });
        $('kosong').hidden = daftar.length > 0;
        $('grid').innerHTML = daftar.map(function (a) {
            var ada = tersedia(a);
            return '<article class="kt-kartu" data-id="' + a.id_alat + '"><div class="kt-gambar">' + ikon(a.kategori) + foto(a) + '<span class="kt-no">No. ' + a.id_alat + '</span></div><div class="kt-badan">' +
                '<span class="kt-kat">' + esc(a.kategori) + '</span><h3>' + esc(a.nama_alat) + '</h3>' +
                '<span class="kt-stok ' + (ada ? 'ada' : 'habis') + '">' + (ada ? 'Tersedia ' + a.stok_tersedia + ' unit' : 'Stok habis') + '</span>' +
                '<div class="kt-harga">' + rp(a.harga_per_hari) + ' <small>/ hari</small></div></div></article>';
        }).join('');
    }

    function cari(id) { return ALAT.filter(function (a) { return String(a.id_alat) === String(id); })[0]; }

    function bukaDetail(id) {
        var a = cari(id), ada = tersedia(a);
        $('detail').innerHTML = '<div class="kt-gambar">' + ikon(a.kategori) + foto(a) + '</div><div class="kt-badan">' +
            '<span class="kt-kat">' + esc(a.kategori) + '</span><h2>' + esc(a.nama_alat) + '</h2>' +
            '<p>' + (CATATAN[a.kategori] || 'Peralatan outdoor siap sewa.') + '</p>' +
            '<dl><dt>Harga</dt><dd>' + rp(a.harga_per_hari) + ' / hari</dd><dt>Stok</dt><dd>' + a.stok_tersedia + ' dari ' + a.stok_total + ' unit</dd></dl>' +
            '<div class="kt-aksi"><button class="tombol tombol-utama" id="tambah" data-id="' + a.id_alat + '"' + (ada ? '' : ' disabled') + '>' +
            (pilih[a.id_alat] ? 'Hapus dari daftar' : 'Tambah ke daftar') + '</button><button class="tombol tombol-garis" id="tutup">Tutup</button></div></div>';
        $('detail').showModal();
    }

    function renderLaci() {
        var ids = Object.keys(pilih);
        $('jml-daftar').textContent = ids.length;
        $('laci-isi').innerHTML = ids.length ? ids.map(function (id) {
            var a = cari(id);
            return '<div class="kt-baris"><span>' + esc(a.nama_alat) + '<br><small>' + rp(a.harga_per_hari) + ' / hari</small></span><button data-hapus="' + id + '">Hapus</button></div>';
        }).join('') : '<p class="kt-kosong">Belum ada alat dipilih.</p>';
        var hari = Math.max(1, parseInt($('hari').value, 10) || 1);
        var total = ids.reduce(function (t, id) { return t + Number(cari(id).harga_per_hari); }, 0) * hari;
        $('total').textContent = rp(total);

        var tombol = $('kirim-wa');
        if (!ids.length) { tombol.removeAttribute('href'); tombol.style.opacity = .5; }
        else {
            var pesan = 'Halo admin, saya mau sewa:\n' + ids.map(function (id) {
                var a = cari(id); return '- ' + a.nama_alat + ' (' + rp(a.harga_per_hari) + '/hari)';
            }).join('\n') + '\nLama sewa: ' + hari + ' hari\nPerkiraan biaya: ' + rp(total);
            tombol.href = 'https://wa.me/' + NOMOR_WA + '?text=' + encodeURIComponent(pesan);
            tombol.style.opacity = 1;
        }
        try { localStorage.setItem('daftar-sewa', JSON.stringify({ ids: ids, hari: hari })); } catch (e) {}
    }

    function toggle(id) { if (pilih[id]) delete pilih[id]; else pilih[id] = true; renderLaci(); }
    function laci(buka) { $('laci').classList.toggle('buka', buka); $('laci').setAttribute('aria-hidden', !buka); }

    $('tab').addEventListener('click', function (e) { var k = e.target.dataset.k; if (k) { kategoriAktif = k; renderTab(); renderGrid(); } });
    $('cari').addEventListener('input', renderGrid);
    $('grid').addEventListener('click', function (e) { var c = e.target.closest('.kt-kartu'); if (c) bukaDetail(c.dataset.id); });
    $('detail').addEventListener('click', function (e) {
        if (e.target.id === 'tutup' || e.target === $('detail')) $('detail').close();
        if (e.target.id === 'tambah') { toggle(e.target.dataset.id); $('detail').close(); }
    });
    $('laci-isi').addEventListener('click', function (e) { if (e.target.dataset.hapus) toggle(e.target.dataset.hapus); });
    $('hari').addEventListener('input', renderLaci);
    $('buka-daftar').addEventListener('click', function () { laci(true); });
    $('tutup-laci').addEventListener('click', function () { laci(false); });

    try {
        var simpan = JSON.parse(localStorage.getItem('daftar-sewa') || 'null');
        if (simpan) { simpan.ids.forEach(function (id) { if (cari(id) && tersedia(cari(id))) pilih[id] = true; }); $('hari').value = simpan.hari || 1; }
    } catch (e) {}
    renderTab(); renderGrid(); renderLaci();
})();