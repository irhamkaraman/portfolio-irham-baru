<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\User;
use App\Support\ImageOptimizer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index()
    {
        $user = User::find(1);
        $portfolios = Portfolio::latest()->get();
        return view('app.portfolio.index', compact('user', 'portfolios'));
    }

    public function add()
    {
        $user = User::find(1);
        $categories = Category::latest()->get();
        return view('app.portfolio.portfolioAdd', compact('user', 'categories'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:ratio=4/3',
                'category' => 'required|exists:categories,id',
                'url' => 'required|url|max:255',
            ]);

            $portfolio = new Portfolio();
            $portfolio->title = $request->title;
            $portfolio->url = $request->url;
            $portfolio->category_id = $request->category;

            if ($request->hasFile('image')) {
                $imageName = ImageOptimizer::optimize($request->file('image'), 'portfolio', ImageOptimizer::MAX_WIDTH_COVER);
                if (!$imageName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $portfolio->image = $imageName;
            }

            $portfolio->save();

            return redirect()->route('portfolio')->with('success', 'Data portfolio berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan portfolio', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $user = User::find(1);
        $portfolio = Portfolio::find($id);
        $categories = Category::latest()->get();
        return view('app.portfolio.portfolioEdit', compact('user', 'portfolio', 'categories'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:ratio=4/3',
                'category' => 'required|exists:categories,id',
                'url' => 'required|url|max:255',
            ]);

            $portfolio = Portfolio::find($id);
            if (!$portfolio) {
                return redirect()->back()->with('error', 'Portfolio tidak ditemukan.');
            }
            $portfolio->title = $request->title;
            $portfolio->url = $request->url;
            $portfolio->category_id = $request->category;

            if ($request->hasFile('image')) {
                if ($portfolio->image) {
                    Storage::delete('public/portfolio/' . $portfolio->image);
                }
                $imageName = ImageOptimizer::optimize($request->file('image'), 'portfolio', ImageOptimizer::MAX_WIDTH_COVER);
                if (!$imageName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $portfolio->image = $imageName;
            }

            $portfolio->save();
            return redirect()->route('portfolio')->with('success', 'Data portfolio berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui portfolio', [
                'portfolio_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function delete($id)
    {
        $portfolio = Portfolio::find($id);
        if ($portfolio->image) {
            Storage::delete('public/portfolio/' . $portfolio->image);
        }
        $portfolio->delete();
        return redirect()->back()->with('success', 'Data portfolio berhasil dihapus');
    }


    // Kategori
    public function category()
    {
        $user = User::find(1);
        $categories = Category::latest()->get();
        return view('app.portfolio.category', compact('user', 'categories'));
    }

    public function categoryAdd()
    {
        $user = User::find(1);
        return view('app.portfolio.categoryAdd', compact('user'));
    }

    public function categoryStore(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
            ]);

            $slug = Str::slug($request->name);

            $category = new Category();
            $category->name = $request->name;
            $category->slug = $slug;
            $category->save();

            return redirect()->route('category')->with('success', 'Data kategori berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan kategori', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function categoryEdit($id)
    {
        $user = User::find(1);
        $category = Category::find($id);
        return view('app.portfolio.categoryEdit', compact('user', 'category'));
    }

    public function categoryUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required',
            ]);

            $slug = Str::slug($request->name);

            $category = Category::find($id);
            $category->name = $request->name;
            $category->slug = $slug;
            $category->save();

            return redirect()->route('category')->with('success', 'Data kategori berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui kategori', [
                'category_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function categoryDelete($id)
    {
        $category = Category::find($id);
        $category->delete();

        $portfolio = Portfolio::where('category_id', $id);
        if ($portfolio->count() > 0) {
            foreach ($portfolio as $item) {
                if ($item->image) {
                    Storage::delete('public/portfolio/' . $item->image);
                }
                $item->delete();
            }
        }

        return redirect()->route('category')->with('success', 'Data kategori berhasil dihapus');
    }
}
