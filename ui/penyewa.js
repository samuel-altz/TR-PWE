//penyewa.js
(function () {
    'use strict';

    var kartu  = document.getElementById('formCard');
    var tombol = document.getElementById('tombol-tambah');

    if (kartu && tombol) {
        tombol.addEventListener('click', function () {
            kartu.hidden = false;
            kartu.scrollIntoView({ behavior: 'smooth', block: 'start' });
            var nama = document.getElementById('nama');
            if (nama) nama.focus({ preventScroll: true });
        });

    
        if (!kartu.hidden) {
            kartu.scrollIntoView({ block: 'start' });
        }
    }

    
    var telp = document.getElementById('no_telp');
    if (telp) {
        telp.addEventListener('input', function () {
            telp.value = telp.value.replace(/[^0-9+\-\s()]/g, '');
        });
    }

    
    var nik = document.getElementById('no_identitas');
    if (nik) {
        nik.addEventListener('input', function () {
            nik.value = nik.value.replace(/[^0-9A-Za-z]/g, '');
        });
    }
})();
