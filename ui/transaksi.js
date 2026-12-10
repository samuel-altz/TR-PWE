//transaksi.js

(function () {
    'use strict';

    var kartu  = document.getElementById('formCard');
    var tombol = document.getElementById('tombol-tambah');

    if (kartu && tombol) {
        tombol.addEventListener('click', function () {
            kartu.hidden = false;
            kartu.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        if (!kartu.hidden) kartu.scrollIntoView({ block: 'start' });
    }

    var form       = document.getElementById('formTransaksi');
    var tglSewa    = document.getElementById('tanggalSewa');
    var tglKembali = document.getElementById('tanggalKembali');
    var selectAlat = document.getElementById('id_alat');
    var jumlah     = document.getElementById('jumlah');
    var infoStok   = document.getElementById('info-stok');
    var kotakHitung = document.getElementById('hitung-biaya');
    if (!form || !tglSewa || !tglKembali) return;

    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    function hitungHari(a, b) {
        var d1 = new Date(a + 'T00:00:00Z'), d2 = new Date(b + 'T00:00:00Z');
        if (isNaN(d1) || isNaN(d2)) return 0;
        return Math.max(1, Math.round((d2 - d1) / 86400000));
    }

    function ambilHargaJumlah() {
        if (form.dataset.harga) {
            return { harga: parseFloat(form.dataset.harga), jml: parseInt(form.dataset.jumlah, 10) };
        }
        if (selectAlat && jumlah && selectAlat.selectedOptions[0] && selectAlat.value) {
            return {
                harga: parseFloat(selectAlat.selectedOptions[0].dataset.harga),
                jml: parseInt(jumlah.value, 10)
            };
        }
        return null;
    }

    function perbarui() {
        tglKembali.min = tglSewa.value;

        if (selectAlat && jumlah) {
            var opsi = selectAlat.selectedOptions[0];
            var stok = opsi && selectAlat.value ? parseInt(opsi.dataset.stok, 10) : 0;
            if (stok > 0) {
                jumlah.max = stok;
                if (infoStok) infoStok.textContent = 'Stok tersedia: ' + stok;
            } else {
                jumlah.removeAttribute('max');
                if (infoStok) infoStok.textContent = '';
            }
        }

        var dt = ambilHargaJumlah();
        if (!dt || !tglSewa.value || !tglKembali.value || isNaN(dt.harga) || isNaN(dt.jml) || dt.jml < 1) {
            kotakHitung.hidden = true;
            return;
        }
        var hari = hitungHari(tglSewa.value, tglKembali.value);
        kotakHitung.hidden = false;
        kotakHitung.textContent = 'Perkiraan biaya: ' + hari + ' hari x ' + dt.jml + ' unit x ' +
            rupiah(dt.harga) + ' = ' + rupiah(hari * dt.harga * dt.jml);
    }

    [tglSewa, tglKembali, selectAlat, jumlah].forEach(function (el) {
        if (el) el.addEventListener('input', perbarui);
        if (el) el.addEventListener('change', perbarui);
    });
    perbarui();
})();
