<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * ImageOptimizer — kompresi & resize gambar backend berbasis GD.
 *
 * Tujuan: upload admin (blog cover, portfolio, avatar/favicon, tech) selalu
 * disimpan sebagai file kecil (< 500 KB) sehingga validasi max:5120 aman dan
 * halaman publik cepat. Fallback aman: bila GD/WebP tidak tersedia atau gagal,
 * file asli dipakai apa adanya (tidak pernah error 500).
 *
 * - Resize proporsional: cover (blog/portfolio) max 1600px, avatar/favicon/tech
 *   max 800px (lebar terpanjang).
 * - Format output: WebP bila didukung, selain itu JPEG. Kualitas mulai 80,
 *   turun bertahap (80→70→60→50→40) sampai ukuran <= 500 KB.
 * - Nama file aman: {uuid}.{ext} — tidak memakai getClientOriginalName().
 */
class ImageOptimizer
{
    /** Ukuran maksimum output dalam byte (500 KB). */
    public const MAX_BYTES = 500 * 1024;

    /** Lebar maksimum untuk cover (blog, portfolio). */
    public const MAX_WIDTH_COVER = 1600;

    /** Lebar maksimum untuk avatar/favicon/tech. */
    public const MAX_WIDTH_SMALL = 800;

    /** Langkah kualitas JPEG/WebP (dari tinggi ke rendah). */
    private const QUALITY_STEPS = [80, 70, 60, 50, 40];

    /**
     * Optimalkan file upload dan simpan ke storage/public/<subdir>/.
     *
     * @return string|null  nama file yang disimpan, atau null bila gagal total
     */
    public static function optimize(UploadedFile $file, string $subdir, int $maxWidth = self::MAX_WIDTH_COVER): ?string
    {
        // Nama file aman (uuid) — tidak pernah memakai nama asli user.
        $safeName = Str::uuid()->toString();

        $source = self::loadSource($file);
        if ($source === null) {
            // GD/imagetype tidak tersedia — simpan asli (fallback aman).
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = $safeName . '.' . $ext;
            Storage::disk('public')->putFileAs($subdir, $file, $name);
            return $name;
        }

        [$img, $srcW, $srcH, $type] = $source;

        try {
            [$outW, $outH] = self::targetSize($srcW, $srcH, $maxWidth);
            $dst = imagecreatetruecolor($outW, $outH);

            // Latar putih untuk JPEG (tanpa alpha -> hitam default).
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefilledrectangle($dst, 0, 0, $outW, $outH, $white);

            imagecopyresampled($dst, $img, 0, 0, 0, 0, $outW, $outH, $srcW, $srcH);

            // Pilih format: WebP bila didukung, selain itu JPEG.
            $useWebp = self::webpSupported();
            $ext = $useWebp ? 'webp' : 'jpg';
            $mime = $useWebp ? 'image/webp' : 'image/jpeg';
            $name = $safeName . '.' . $ext;

            // Kompresi bertingkat sampai <= MAX_BYTES.
            $quality = self::findQuality($dst, $useWebp);

            // Simpan ke storage.
            $tmpPath = tempnam(sys_get_temp_dir(), 'opt');
            self::write($dst, $tmpPath, $useWebp, $quality);
            $stored = Storage::disk('public')->put($subdir . '/' . $name, file_get_contents($tmpPath));
            @unlink($tmpPath);
            imagedestroy($dst);
            imagedestroy($img);

            if (!$stored) {
                return null;
            }
            return $name;
        } catch (\Throwable $e) {
            Log::warning('ImageOptimizer gagal memproses, simpan asli', [
                'error' => $e->getMessage(),
            ]);
            imagedestroy($img);
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $name = $safeName . '.' . $ext;
            Storage::disk('public')->putFileAs($subdir, $file, $name);
            return $name;
        }
    }

    /**
     * Muat sumber gambar menjadi GD resource. Null bila tidak bisa.
     *
     * @return array{0: \GdImage, 1: int, 2: int, 3: int}|null
     */
    private static function loadSource(UploadedFile $file): ?array
    {
        if (!function_exists('imagecreatetruecolor')) {
            return null;
        }
        $real = $file->getRealPath();
        if (!is_file($real)) {
            return null;
        }
        $data = @file_get_contents($real);
        if ($data === false) {
            return null;
        }
        $info = @getimagesizefromstring($data);
        if ($info === false) {
            return null;
        }
        [$w, $h, $type] = $info;
        $img = match ($type) {
            IMAGETYPE_JPEG, IMAGETYPE_PNG => @imagecreatefromstring($data),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($data) : null,
            default        => null,
        };
        if (!$img) {
            return null;
        }
        return [$img, $w, $h, $type];
    }

    private static function targetSize(int $w, int $h, int $maxWidth): array
    {
        $long = max($w, $h);
        if ($long <= $maxWidth) {
            return [$w, $h];
        }
        $scale = $maxWidth / $long;
        return [max(1, (int) round($w * $scale)), max(1, (int) round($h * $scale))];
    }

    private static function webpSupported(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromwebp');
    }

    /**
     * Cari kualitas terbaik yang menghasilkan ukuran <= MAX_BYTES.
     * Selalu mengembalikan kualitas terendah bila tidak ada yang cocok.
     */
    private static function findQuality(\GdImage $img, bool $webp): int
    {
        $tmp = tempnam(sys_get_temp_dir(), 'q');
        $best = self::QUALITY_STEPS[count(self::QUALITY_STEPS) - 1];
        foreach (self::QUALITY_STEPS as $q) {
            self::write($img, $tmp, $webp, $q);
            $size = @filesize($tmp);
            $best = $q;
            if ($size !== false && $size <= self::MAX_BYTES) {
                break;
            }
        }
        @unlink($tmp);
        return $best;
    }

    private static function write(\GdImage $img, string $path, bool $webp, int $quality): void
    {
        if ($webp) {
            @imagewebp($img, $path, $quality);
        } else {
            @imagejpeg($img, $path, $quality);
        }
    }
}
