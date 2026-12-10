(function () {
    'use strict';

    // 1. Handle Pesan Notifikasi (Tutup otomatis & tombol close)
    document.querySelectorAll('.pesan').forEach(function (kotak) {
        var tutup = kotak.querySelector('.pesan-tutup');
        if (tutup) tutup.addEventListener('click', function () { kotak.remove(); });
        if (kotak.classList.contains('pesan-sukses')) {
            setTimeout(function () { kotak.remove(); }, 6000);
        }
    });

    // 2. Handle Dialog Konfirmasi Hapus
    var dialog = null;
    function buatDialog() {
        dialog = document.createElement('dialog');
        dialog.className = 'konfirmasi';
        dialog.innerHTML =
            '<form method="dialog">' +
            '  <div class="konfirmasi-isi"><h2></h2><p></p></div>' +
            '  <div class="konfirmasi-aksi">' +
            '    <button class="tombol tombol-garis" value="batal">Batal</button>' +
            '    <button class="tombol tombol-bahaya" value="ya"></button>' +
            '  </div>' +
            '</form>';
        document.body.appendChild(dialog);
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.dataset || !form.dataset.konfirmasi || form.dataset.sudahKonfirmasi) return;
        e.preventDefault();

        if (typeof HTMLDialogElement === 'undefined') {
            if (window.confirm(form.dataset.konfirmasi)) { form.dataset.sudahKonfirmasi = '1'; form.submit(); }
            return;
        }

        if (!dialog) buatDialog();
        dialog.querySelector('h2').textContent = form.dataset.judulKonfirmasi || 'Yakin?';
        dialog.querySelector('p').textContent = form.dataset.konfirmasi;
        dialog.querySelector('[value="ya"]').textContent = form.dataset.tombolKonfirmasi || 'Ya, lanjutkan';
        dialog.querySelector('[value="ya"]').className = 'tombol ' + (form.dataset.gayaKonfirmasi === 'utama' ? 'tombol-utama' : 'tombol-bahaya');

        dialog.addEventListener('close', function saat() {
            dialog.removeEventListener('close', saat);
            if (dialog.returnValue === 'ya') {
                form.dataset.sudahKonfirmasi = '1';
                form.submit();
            }
        });
        dialog.returnValue = '';
        dialog.showModal();
    });

    // 3. Handle Pencarian & Filter Tabel
    var keadaan = {}; 
    function terapkan(idTabel) {
        var tabel = document.getElementById(idTabel);
        if (!tabel) return;
        var s = keadaan[idTabel] || { kata: '', kelompok: '' };
        var cocokAda = 0;

        tabel.querySelectorAll('tbody tr:not(.tak-ada-hasil)').forEach(function (baris) {
            if (baris.dataset.kosong) return;
            var teks = baris.textContent.toLowerCase();
            var cocokKata = s.kata === '' || teks.indexOf(s.kata) !== -1;
            var cocokKel = s.kelompok === '' || (baris.dataset.kelompok || '').split(' ').indexOf(s.kelompok) !== -1;
            var tampil = cocokKata && cocokKel;
            baris.hidden = !tampil;
            if (tampil) cocokAda++;
        });

        var pesanKosong = tabel.querySelector('tr.tak-ada-hasil');
        if (pesanKosong) pesanKosong.hidden = cocokAda > 0;

        var hitung = document.querySelector('[data-hitung-tabel="' + idTabel + '"]');
        if (hitung) hitung.textContent = cocokAda;
    }

    document.querySelectorAll('input[data-cari-tabel]').forEach(function (kolom) {
        var id = kolom.dataset.cariTabel;
        kolom.addEventListener('input', function () {
            keadaan[id] = keadaan[id] || { kata: '', kelompok: '' };
            keadaan[id].kata = kolom.value.trim().toLowerCase();
            terapkan(id);
        });
    });

    document.querySelectorAll('.chip[data-filter-tabel]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            var id = chip.dataset.filterTabel;
            keadaan[id] = keadaan[id] || { kata: '', kelompok: '' };
            keadaan[id].kelompok = chip.dataset.filterNilai;
            document.querySelectorAll('.chip[data-filter-tabel="' + id + '"]').forEach(function (c) {
                c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
            });
            terapkan(id);
        });
    });

    // 4. Animasi Scroll Reveal (Intersection Observer)
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Targetkan elemen yang mau dianimasikan saat di-scroll
        document.querySelectorAll('.ringkasan-item, .menu-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(16px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    });

})();