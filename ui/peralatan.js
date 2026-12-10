
(function () {
    'use strict';

    var kolom = document.getElementById('harga_per_hari');
    var info  = document.getElementById('pratinjau-harga');
    if (!kolom || !info) return;

    function format(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function perbarui() {
        var nilai = parseFloat(kolom.value);
        info.textContent = isNaN(nilai) ? '' : format(nilai) + ' per hari';
    }

    kolom.addEventListener('input', perbarui);
    perbarui();
})();
