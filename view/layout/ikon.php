<?php
if (!function_exists('ikon')) {
    function ikon(string $nama, int $ukuran = 18): string
    {
        $bentuk = [
            'beranda'  => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',
            'alat'     => '<path d="M3 20 12 4l9 16z"/><path d="M12 20l-3-5h6z"/>',
            'orang'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
            'struk'    => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
            'tambah'   => '<path d="M12 5v14M5 12h14"/>',
            'cari'     => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
            'ubah'     => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
            'hapus'    => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
            'kembali'  => '<path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/>',
            'cek'      => '<path d="M5 12l5 5 9-10"/>',
            'jam'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'awas'     => '<path d="M12 3 2 21h20z"/><path d="M12 10v5M12 18v.01"/>',
            'panah'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'tutup'    => '<path d="M6 6l12 12M18 6 6 18"/>',
            'keluar'   => '<path d="M9 4H5v16h4"/><path d="M16 8l4 4-4 4M20 12H9"/>',
            'perisai'  => '<path d="M12 3l8 3v6c0 4.5-3.4 7.8-8 9-4.6-1.2-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
            'riwayat'  => '<path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/><path d="M12 8v4l3 2"/>',
            'kosong'   => '<path d="M3 20 12 4l9 16z" stroke-dasharray="3 3"/>',
        ];
        $isi = $bentuk[$nama] ?? '';
        return '<svg class="ikon" width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" '
             . 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
             . $isi . '</svg>';
    }
}
