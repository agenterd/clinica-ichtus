<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Convenio;
use App\Models\ConvenioBanner;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Professional;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'pages' => Page::count(),
                'menuItems' => MenuItem::count(),
                'professionals' => Professional::count(),
                'testimonials' => Testimonial::count(),
                'convenios' => Convenio::count(),
                'banners' => ConvenioBanner::count(),
                'plans' => Plan::count(),
                'heroSlides' => HeroSlide::count(),
            ],
        ]);
    }
}
