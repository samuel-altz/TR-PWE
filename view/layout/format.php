<?php
if (!function_exists('waktuIndo')) {
    // "2026-12-10 14:05:09" -> "10 Des 2026, 14.05"
    function waktuIndo(?string $waktu): string
    {
        if (!$waktu) return '-';
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $waktu);
        if (!$d) return $waktu;
        return (int)$d->format('j') . ' ' . $bulan[(int)$d->format('n')] . ' ' . $d->format('Y') . ', ' . $d->format('H.i');
    }
}

if (!function_exists('inisial')) {
    function inisial(string $nama): string
    {
        $kata = preg_split('/\s+/', trim($nama));
        $hasil = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1));
        if (count($kata) > 1) {
            $hasil .= mb_strtoupper(mb_substr(end($kata), 0, 1));
        }
        return $hasil;
    }
}
