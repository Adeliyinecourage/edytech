<?php

namespace App\\Http\\Controllers\\Public;

use App\\Http\\Controllers\\Controller;

class AboutController extends Controller
{
    public function __invoke()
    {
        return view('public.about', [
            'pageTitle' => 'About EdyTech | Phone Repair & Microsoldering',
            'pageDescription' => 'Learn about EdyTech, our approach to phone repair, motherboard-level diagnostics and practical microsoldering training.',
        ]);
    }
}
