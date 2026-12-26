<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Education;
use App\Models\Experiences;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Team;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Data profil yang dipakai lintas halaman publik.
     */
    private function shared(): array
    {
        return [
            'user' => User::find(1),
            'services' => Service::latest()->get(),
            'teams' => Team::latest()->get(),
            'technologies' => Technology::latest()->get(),
            'educations' => Education::latest('start_date')->get(),
            'experiences' => Experiences::latest('start_date')->get(),
            'skills' => Skill::latest()->get(),
            'portfolios' => Portfolio::latest()->get(),
            'categories' => Category::latest()->get(),
            'blogs' => Blog::latest()->get(),
        ];
    }

    /**
     * GET / — Home: profil + foto, lokasi/status, about singkat,
     * services, skills, tech stack, project unggulan, blog terbaru, CTA.
     */
    public function home()
    {
        $data = $this->shared();
        return view('public.home', $data);
    }

    /**
     * GET /about — Tentang lengkap, timeline education & experiences,
     * skills, dan teams.
     */
    public function about()
    {
        $data = $this->shared();
        return view('public.about', $data);
    }

    /**
     * GET /projects — Katalog proyek dengan filter kategori.
     */
    public function projects(Request $request)
    {
        $data = $this->shared();
        $category = $request->query('category');

        $portfolios = Portfolio::latest()
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->get();

        $activeCategory = $category;
        return view('public.projects', array_merge($data, [
            'portfolios' => $portfolios,
            'activeCategory' => $activeCategory,
        ]));
    }

    /**
     * GET /projects/{portfolio} — Detail proyek (route model binding aman, pakai id).
     */
    public function project(Portfolio $portfolio)
    {
        $data = $this->shared();
        return view('public.project', array_merge($data, [
            'portfolio' => $portfolio,
        ]));
    }

    /**
     * GET /blog — Daftar artikel.
     */
    public function blog()
    {
        $data = $this->shared();
        return view('public.blog', $data);
    }

    /**
     * GET /blog/{blog} — Halaman baca editorial (rich text via HtmlSanitizer).
     */
    public function blogPost(Blog $blog)
    {
        $data = $this->shared();
        return view('public.blog-post', array_merge($data, [
            'post' => $blog,
        ]));
    }

    /**
     * GET /contact — Halaman kontak bersih (form dipost ke contact.store).
     */
    public function contact()
    {
        $data = $this->shared();
        return view('public.contact', $data);
    }
}
