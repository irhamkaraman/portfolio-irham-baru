<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Technology;
use App\Models\User;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $user = User::find(1);
        return view('app.about.about-me', compact('user'));
    }

    public function aboutUpdate(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'about' => 'required',
                'avatar' => 'image|mimes:jpeg,png,webp|max:5120|dimensions:ratio=1/1',
                'favicon' => 'image|mimes:jpeg,png,webp|max:5120|dimensions:ratio=1/1',
                'whatsapp' => 'required|numeric|digits:12',
                'instagram' => 'required',
                'github' => 'required',
                'linkedin' => 'required',
                'address' => 'required',
                'birthdate' => 'required',
                'new_password' => 'nullable|min:8',
                'old_password' => 'nullable'
            ]);

            $user = User::find(1);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->about = $request->about;
            $user->birthdate = $request->birthdate;
            $user->whatsapp = $request->whatsapp;
            $user->instagram = $request->instagram;
            $user->github = $request->github;
            $user->linkedin = $request->linkedin;
            $user->address = $request->address;

            if ($request->filled('new_password')) {
                if ($request->filled('old_password')) {
                    if (!Hash::check($request->old_password, $user->password)) {
                        return redirect()->back()->with('error', 'Password lama tidak cocok');
                    } elseif ($request->new_password == $request->old_password) {
                        return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password lama');
                    } else {
                        $user->password = bcrypt($request->new_password);
                    }
                } else {
                    return redirect()->back()->with('error', 'Password lama harus diisi');
                }
            }

            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    Storage::delete('public/avatar/' . $user->avatar);
                }
                $avatarName = ImageOptimizer::optimize($request->file('avatar'), 'avatar', ImageOptimizer::MAX_WIDTH_SMALL);
                if (!$avatarName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $user->avatar = $avatarName;
            }
            if ($request->hasFile('favicon')) {
                if ($user->favicon) {
                    Storage::delete('public/favicon/' . $user->favicon);
                }
                $faviconName = ImageOptimizer::optimize($request->file('favicon'), 'favicon', ImageOptimizer::MAX_WIDTH_SMALL);
                if (!$faviconName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $user->favicon = $faviconName;
            }
            $user->save();

            return redirect()->route('about')->with('success', 'Data profil berhasil diperbarui');

        } catch (\Exception $e) {
            Log::error('Gagal memperbarui profil', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function services()
    {
        $user = User::find(1);
        $services = Service::latest()->get();
        return view('app.about.services', compact( 'services', 'user'));
    }

    public function serviceEdit($id)
    {
        $user = User::find(1);
        $service = Service::find($id);
        return view('app.about.serviceEdit', compact('service', 'user'));
    }

    public function serviceUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'title' => 'required',
                'icon' => 'nullable|mimes:svg',
                'description' => 'required',
            ]);

            $service = Service::find($id);
            $service->title = $request->title;
            $service->description = $request->description;

            if ($request->hasFile('icon')) {
                if ($service->icon) {
                    Storage::delete('public/services/' . $service->icon);
                }
                // Nama file: timestamp.ext (bukan getClientOriginalName) —
                // guardrail proyek. SVG dicek kontennya agar tidak mengandung
                // script (XSS via SVG upload).
                $iconFile = $request->file('icon');
                $raw = file_get_contents($iconFile->getRealPath());
                if (preg_match('/<script|onload=|onerror=|javascript:/i', $raw)) {
                    return redirect()->back()->with('error', 'File icon SVG mengandung skrip berbahaya');
                }
                $iconName = now()->format('Ymd_His') . '.' . $iconFile->getClientOriginalExtension();
                $iconFile->storeAs('public/services', $iconName);
                $service->icon = $iconName;
            }

            $service->save();
            return redirect()->route('services')->with('success', 'Data keahlian berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui keahlian', [
                'service_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    // Tech Images
    public function techImages()
    {
        $user = User::find(1);
        $technologies = Technology::latest()->get();

        return view('app.about.techImages', compact('user', 'technologies'));
    }

    public function techImagesAdd()
    {
        $user = User::find(1);
        return view('app.about.techImagesAdd', compact('user'));
    }

    public function techImagesStore(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,webp|max:5120',
                'url' => 'required|url',
            ]);

            $technology = new Technology();
            $technology->url = $request->url;
            if ($request->hasFile('image')) {
                $imageName = ImageOptimizer::optimize($request->file('image'), 'technologies', ImageOptimizer::MAX_WIDTH_SMALL);
                if (!$imageName) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar. Silakan coba lagi.');
                }
                $technology->image = $imageName;
            }
            $technology->save();
            return redirect()->route('tech-images')->with('success', 'Data gambar teknologi berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan gambar teknologi', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }


    public function techImagesDelete($id)
    {
        $technology = Technology::find($id);
        if ($technology) {
            if ($technology->image) {
                Storage::delete('public/technologies/' . $technology->image);
            }
            $technology->delete();
        }
        return redirect()->back()->with('success', 'Data gambar teknologi berhasil dihapus');
    }

}
