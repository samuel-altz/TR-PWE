

(function () {
    'use strict';

    var kartu  = document.getElementById('formCard');
    var tombol = document.getElementById('tombol-tambah');

    if (kartu && tombol) {
        tombol.addEventListener('click', function () {
            kartu.hidden = false;
            kartu.scrollIntoView({ behavior: 'smooth', block: 'start' });
            var kolom = document.getElementById('username') || document.getElementById('nama');
            if (kolom && !kolom.disabled) kolom.focus({ preventScroll: true });
        });

        
        if (!kartu.hidden) {
            kartu.scrollIntoView({ block: 'start' });
        }
    }

    
    var username = document.getElementById('username');
    if (username) {
        username.addEventListener('input', function () {
            username.value = username.value.replace(/[^0-9A-Za-z_.]/g, '');
        });
    }
})();
