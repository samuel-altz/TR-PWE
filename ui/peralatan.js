(function () {
    'use strict';

    // ==========================================
    // 1. LOGIKA FORMAT HARGA (Dari kode lama kamu)
    // ==========================================
    var kolomHarga = document.getElementById('harga_per_hari');
    var infoHarga  = document.getElementById('pratinjau-harga');
    
    if (kolomHarga && infoHarga) {
        var formatRupiah = function(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        };
        var perbaruiHarga = function() {
            var nilai = parseFloat(kolomHarga.value);
            infoHarga.textContent = isNaN(nilai) ? '' : formatRupiah(nilai) + ' per hari';
        };
        kolomHarga.addEventListener('input', perbaruiHarga);
        perbaruiHarga();
    }

    // ==========================================
    // 2. LOGIKA MODAL TAMBAH & UBAH ALAT
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('modal-alat');
        var form = document.getElementById('form-alat');
        
        // Pastikan elemen modal ada di halaman ini (biar gak error di halaman lain)
        if (!modal || !form) return; 

        var judul = document.getElementById('modal-judul');
        var inputId = document.getElementById('modal-id');
        var infoDisewa = document.getElementById('modal-info-disewa');
        var btnSimpan = document.getElementById('modal-tombol-simpan');
        var inputGambar = document.getElementById('gambar');
        var infoGambar = document.getElementById('modal-info-gambar');

        // --- Aksi Tombol Tambah ---
        var btnTambah = document.getElementById('tombol-buka-tambah');
        if (btnTambah) {
            btnTambah.addEventListener('click', function() {
                form.reset();
                form.action = 'index.php?page=peralatan&aksi=simpan';
                judul.textContent = 'Tambah alat';
                btnSimpan.textContent = 'Tambah alat';
                inputId.value = '';
                
                if (infoDisewa) infoDisewa.style.display = 'none';
                
                if (inputGambar) {
                    inputGambar.required = false;
                    inputGambar.value = '';
                }
                if (infoGambar) infoGambar.style.display = 'none';

                modal.showModal();
                document.getElementById('nama_alat').focus();
            });
        }

        // --- Aksi Tombol Ubah ---
        document.querySelectorAll('[data-aksi="ubah"]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var data = this.dataset;
                form.reset();
                form.action = 'index.php?page=peralatan&aksi=update';
                judul.textContent = 'Ubah alat';
                btnSimpan.textContent = 'Simpan perubahan';
                
                inputId.value = data.id;
                document.getElementById('nama_alat').value = data.nama;
                document.getElementById('kategori').value = data.kategori;
                document.getElementById('stok_total').value = data.stok;
                document.getElementById('harga_per_hari').value = data.harga;
                
                if (parseInt(data.disewa) > 0) {
                    infoDisewa.textContent = 'Sedang disewa: ' + data.disewa + '. Stok total tidak bisa lebih kecil dari ini.';
                    infoDisewa.style.display = 'block';
                } else {
                    infoDisewa.style.display = 'none';
                }

                if (inputGambar) {
                    inputGambar.required = false;
                }
                if (infoGambar) infoGambar.style.display = 'block';
                
                modal.showModal();
                document.getElementById('nama_alat').focus();
            });
        });

        // --- Aksi Tombol Batal ---
        var btnTutup = document.getElementById('tombol-tutup-modal');
        if (btnTutup) {
            btnTutup.addEventListener('click', function() {
                modal.close();
            });
        }
    });

})();