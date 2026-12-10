

(function () {
    'use strict';

    var kolom  = document.getElementById('password');
    var centang = document.getElementById('lihat-sandi');
    if (!kolom || !centang) return;

    centang.addEventListener('change', function () {
        kolom.type = centang.checked ? 'text' : 'password';
    });
})();