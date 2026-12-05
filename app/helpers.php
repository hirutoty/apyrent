<?php

if (!function_exists('formatSisaWaktu')) {
    function formatSisaWaktu(int $seconds): string
    {
        if ($seconds <= 0)   return '0 jam';
        $hari = (int) floor($seconds / 86400);
        if ($hari >= 1)      return $hari . ' hari';
        $jam  = (int) floor($seconds / 3600);
        if ($jam  >= 1)      return $jam  . ' jam';
        return '< 1 jam';
    }
}

if (!function_exists('terbilang')) {
    /**
     * Convert number to Indonesian words (terbilang)
     * 
     * @param int|float $angka
     * @return string
     */
    function terbilang($angka): string
    {
        $angka = abs($angka);
        $angka = floor($angka); // Ambil nilai integer saja
        
        $huruf = [
            '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 
            'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 
            'Sebelas'
        ];
        
        if ($angka < 12) {
            return $huruf[$angka];
        } elseif ($angka < 20) {
            return terbilang($angka - 10) . ' Belas';
        } elseif ($angka < 100) {
            return terbilang(floor($angka / 10)) . ' Puluh ' . terbilang($angka % 10);
        } elseif ($angka < 200) {
            return 'Seratus ' . terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return terbilang(floor($angka / 100)) . ' Ratus ' . terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return 'Seribu ' . terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return terbilang(floor($angka / 1000)) . ' Ribu ' . terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return terbilang(floor($angka / 1000000)) . ' Juta ' . terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            return terbilang(floor($angka / 1000000000)) . ' Milyar ' . terbilang($angka % 1000000000);
        } elseif ($angka < 1000000000000000) {
            return terbilang(floor($angka / 1000000000000)) . ' Triliun ' . terbilang($angka % 1000000000000);
        }
        
        return 'Angka Terlalu Besar';
    }
}
