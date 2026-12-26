<?php

namespace App\Support;

/**
 * Pembersih nama tampilan.
 *
 * Kolom `users.name` di DB menyimpan HTML seperti "Lazuardi<br/>Irham Karaman"
 * (dari editor lama). Saat dirender dengan {{ }} nama tampil sebagai teks
 * literal "<br/>". Helper ini mengubah <br> menjadi spasi lalu strip_tags,
 * sehingga nama tampil rapi tanpa tag bocor, dan tetap aman dirender {{ }}.
 */
class NameCleaner
{
    /**
     * Bersihkan nama dari HTML/tag, ubah <br> menjadi spasi.
     */
    public static function clean(?string $name): string
    {
        if ($name === null || trim($name) === '') {
            return '';
        }

        // Ubah <br>, <br/>, <br /> (case-insensitive) menjadi spasi.
        $name = preg_replace('/<br\s*\/?>/iu', ' ', $name);

        // Buang sisa tag HTML apa pun, lalu rapikan spasi.
        $name = strip_tags($name);
        $name = preg_replace('/\s+/u', ' ', $name);

        return trim($name);
    }
}
