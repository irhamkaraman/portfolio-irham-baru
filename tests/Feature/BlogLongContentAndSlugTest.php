<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Fitur perbaikan produksi:
 *  1. blogs.content -> longText: simpan artikel HTML panjang (>4000 char).
 *  2. Slug otomatis (Str::slug, kebab-case lowercase) + unik.
 *  3. Route publik /blog/{slug} = 200, /blog/{id} = 404.
 *  4. Kompresi gambar backend (ImageOptimizer) menghasilkan file < 500 KB.
 */
class BlogLongContentAndSlugTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        // User id=1 wajib ada untuk halaman publik (User::find(1)).
        User::factory()->create(['id' => 1, 'password' => bcrypt('password')]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Cara Membuat Blog Laravel',
            'slug' => '',
            'description' => 'Ringkasan singkat artikel.',
            'content' => '<p>Isi artikel</p>',
            'published_at' => '2026-12-27',
            'image' => UploadedFile::fake()->image('cover.jpg', 1200, 800, 'jpeg'),
        ], $overrides);
    }

    /** @test */
    public function blog_content_dapat_menyimpan_artikel_html_panjang(): void
    {
        // > 4000 karakter — melebihi batas string(255) lama yang menyebabkan
        // SQLSTATE[22001] "Data too long" di produksi.
        $longHtml = '<p>' . str_repeat('Ini paragraf panjang untuk menguji kolom longText. ', 120) . '</p>';

        $blog = Blog::create([
            'title' => 'Artikel Panjang',
            'slug' => 'artikel-panjang',
            'image' => 'x.webp',
            'description' => 'Deskripsi',
            'content' => $longHtml,
            'published_at' => '2026-12-27',
        ]);

        $this->assertNotNull($blog->id);
        $this->assertGreaterThan(4000, strlen($blog->content));
        $this->assertSame($longHtml, $blog->fresh()->content);
    }

    /** @test */
    public function slug_otomatis_menghasilkan_kebab_case_lowercase(): void
    {
        // Simulasi payload dari form: slug kosong -> controller meng-generate.
        $this->actingAs(User::find(1));
        $response = $this->post(route('blog.store'), $this->validPayload([
            'title' => 'Merombak Tampilan Website Dengan Tailwind!',
            'slug' => '',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('blogs', [
            'slug' => 'merombak-tampilan-website-dengan-tailwind',
        ]);
    }

    /** @test */
    public function slug_unik_menambahkan_suffix_saat_duplikat(): void
    {
        Blog::create([
            'title' => 'Artikel Pertama',
            'slug' => 'artikel-pertama',
            'image' => 'a.webp',
            'description' => 'd',
            'content' => '<p>x</p>',
            'published_at' => '2026-12-27',
        ]);

        $this->actingAs(User::find(1));
        $response = $this->post(route('blog.store'), $this->validPayload([
            'title' => 'Artikel Pertama',
            'slug' => 'artikel-pertama', // duplikat -> harus disuffix
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('blogs', [
            'slug' => 'artikel-pertama-1',
        ]);
    }

    /** @test */
    public function route_publik_blog_pakai_slug_bukan_id(): void
    {
        $blog = Blog::create([
            'title' => 'Artikel Slug',
            'slug' => 'artikel-slug-123',
            'image' => 'a.webp',
            'description' => 'd',
            'content' => '<p>x</p>',
            'published_at' => '2026-12-27',
        ]);

        // URL slug -> 200
        $this->get(route('public.blog-post', $blog))->assertOk();

        // URL id numerik -> 404 (tidak mengekspos ID)
        $this->get('/blog/' . $blog->id)->assertNotFound();
    }

    /** @test */
    public function image_optimizer_mengompresi_gambar_di_bawah_500kb(): void
    {
        // Buat gambar PNG 2400x1800 (rasio 4:3) yang besar.
        $png = imagecreatetruecolor(2400, 1800);
        imagefill($png, 0, 0, imagecolorallocate($png, 200, 120, 40));
        ob_start();
        imagepng($png);
        $pngData = ob_get_clean();
        imagedestroy($png);

        $file = UploadedFile::fake()->createWithContent('cover.png', $pngData);
        $file->mimeType = fn () => 'image/png';

        $name = \App\Support\ImageOptimizer::optimize($file, 'blogs', \App\Support\ImageOptimizer::MAX_WIDTH_COVER);

        $this->assertNotNull($name);
        // File tersimpan di storage/public/blogs/...
        Storage::disk('public')->assertExists('blogs/' . $name);
        // Ukuran <= 500 KB (MAX_BYTES)
        $size = Storage::disk('public')->size('blogs/' . $name);
        $this->assertLessThanOrEqual(\App\Support\ImageOptimizer::MAX_BYTES, $size);
        // Lebar <= 1600px (diresize)
        $stored = Storage::disk('public')->get('blogs/' . $name);
        $info = getimagesizefromstring($stored);
        $this->assertNotNull($info);
        $this->assertLessThanOrEqual(1600, max($info[0], $info[1]));
    }
}
