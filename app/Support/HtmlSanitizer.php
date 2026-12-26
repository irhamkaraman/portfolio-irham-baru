<?php

namespace App\Support;

/**
 * Sanitizer HTML sederhana untuk konten rich-text (about & blog).
 *
 * Menggabungkan strip_tags (allowlist tag) dengan pembersihan atribut berbahaya
 * yang TIDAK dihapus oleh strip_tags: event handler (on*), javascript:/vbscript:/data:
 * pada href/src, dan style. Ini menutup celah XSS yang masih terbuka pada
 * `strip_tags` polos (atribut tetap lolos).
 *
 * Catatan: untuk sanitasi tingkat produksi yang lebih ketat, pertimbangkan
 * HTMLPurifier (mews/purifier). Kelas ini adalah lapisan pertahanan praktis
 * tanpa dependensi tambahan.
 */
class HtmlSanitizer
{
    /** Tag HTML yang diizinkan (harus sama dengan allowlist strip_tags). */
    protected const ALLOWED_TAGS = '<p><br><b><strong><i><em><u><ul><ol><li><a><h1><h2><h3><h4><h5><h6><blockquote><code><pre><hr><img>';

    /**
     * Bersihkan HTML dari XSS.
     *
     * @param  string|null  $html
     * @return string
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // 1. Hapus atribut event handler (onclick, onerror, onload, ...).
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/ius', '', $html);

        // 2. Netralkan protokol berbahaya pada atribut URL (href/src/action/dst).
        //    Termasuk data: URI yang membawa HTML berbahaya (data:text/html,<script>...).
        $html = preg_replace(
            '/(href|src|action|formaction|data-src|srcset|poster)\s*=\s*(["\']?)\s*(?:javascript|vbscript|data):[^"\'<>\s]*\2/ius',
            '$1=$2#',
            $html
        );

        // 3. Hapus atribut style (sumber risiko CSS injection/exfiltrasi).
        $html = preg_replace('/\s+style\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/ius', '', $html);

        // 4. Potong tag di luar allowlist.
        $html = strip_tags($html, self::ALLOWED_TAGS);

        // 5. Pertahanan berlapis: buang sisa event handler/atribut berbahaya
        //    yang mungkin lolos setelah strip_tags.
        $html = preg_replace('/\s+on[a-z]+\s*=/ius', ' ', $html);

        return trim($html);
    }
}
