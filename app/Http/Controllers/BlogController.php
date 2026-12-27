<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $user = User::find(1);
        $blogs = Blog::latest()->get()->map(function ($blog) {
            $description = $blog->description;
            $words = explode(' ', $description);
            $blog->description = implode(' ', array_slice($words, 0, 5));
            return $blog;
        });
        return view('app.blog.index', compact('user', 'blogs'));
    }

    public function add()
    {
        $user = User::find(1);
        return view('app.blog.add', compact('user'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:ratio=3/2',
                'title' => 'required|max:150',
                'slug' => 'nullable|max:200',
                'description' => 'required|max:500',
                'content' => 'required',
                'published_at' => 'required|date',
            ]);

            // Kompresi backend (GD) -> WebP/JPEG < 500 KB, nama aman uuid.
            $imageName = ImageOptimizer::optimize($request->file('image'), 'blogs', ImageOptimizer::MAX_WIDTH_COVER);
            if (!$imageName) {
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
            }

            $blog = new Blog();
            $blog->image = $imageName;
            $blog->title = $request->title;
            $blog->slug = $this->uniqueSlug($request->slug, $request->title);
            $blog->description = $request->description;
            $blog->content = $request->content;
            $blog->published_at = $request->published_at;
            $blog->save();

            return redirect()->route('blog')->with('success', 'Blog berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan blog baru', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $user = User::find(1);
        $blog = Blog::find($id);
        return view('app.blog.edit', compact('blog', 'user'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:ratio=3/2',
                'title' => 'required|max:150',
                'slug' => 'nullable|max:200',
                'description' => 'required|max:500',
                'content' => 'required',
                'published_at' => 'required|date',
            ]);

            $blog = Blog::find($id);
            if (!$blog) {
                return redirect()->back()->with('error', 'Blog tidak ditemukan.');
            }

            $blog->title = $request->title;
            $blog->slug = $this->uniqueSlug($request->slug, $request->title, $blog->id);
            $blog->description = $request->description;
            $blog->content = $request->content;
            $blog->published_at = $request->published_at;

            if ($request->hasFile('image')) {
                if ($blog->image) {
                    Storage::delete('public/blogs/' . $blog->image);
                }
                $imageName = ImageOptimizer::optimize($request->file('image'), 'blogs', ImageOptimizer::MAX_WIDTH_COVER);
                if (!$imageName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $blog->image = $imageName;
            }
            $blog->save();

            return redirect()->route('blog')->with('success', 'Blog berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui blog', [
                'blog_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function delete($id)
    {
        $blog = Blog::find($id);
        if ($blog) {
            if ($blog->image) {
                Storage::delete('public/blogs/' . $blog->image);
            }
            $blog->delete();
        }
        return redirect()->back()->with('success', 'Blog berhasil dihapus');
    }

    /**
     * Normalisasi slug via Str::slug (kebab-case lowercase) + unique di tabel.
     * Abaikan ID sendiri saat edit (untuk rule unique).
     */
    private function uniqueSlug(?string $raw, string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($raw ?: $title);
        $base = $slug;
        $i = 1;
        while (Blog::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
