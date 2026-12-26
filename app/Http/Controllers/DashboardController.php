<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Skill;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $user = User::find(1);
        $stats = [
            'portfolios' => Portfolio::count(),
            'blogs' => Blog::count(),
            'contacts' => Contact::count(),
            'skills' => Skill::count(),
            'services' => Service::count(),
        ];
        return view('app.dashboard.index', compact('user', 'stats'));
    }
}
