<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('public.home', [
            'featuredServices' => Service::published()->featured()->ordered()->with('category')->limit(6)->get(),
            'faqs' => Faq::published()->where('is_featured', true)->ordered()->limit(5)->get(),
            'testimonials' => Testimonial::approved()->latest('reviewed_on')->limit(6)->get(),
        ]);
    }
}
