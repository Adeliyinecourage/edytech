<?php

namespace App\\Http\\Controllers\\Public;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Setting;

class LegalPageController extends Controller
{
    private const PAGES = [
        'privacy' => ['title' => 'Privacy Policy', 'key' => 'legal_privacy_content'],
        'terms' => ['title' => 'Terms & Conditions', 'key' => 'legal_terms_content'],
        'cookies' => ['title' => 'Cookie Policy', 'key' => 'legal_cookies_content'],
    ];

    public function show(string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);
        $definition = self::PAGES[$page];

        $content = Setting::get($definition['key'], 'This page is being prepared. Please contact EdyTech if you need more information.');

        return view('public.legal', [
            'slug' => $page,
            'page' => $definition,
            'content' => $content,
        ]);
    }
}
