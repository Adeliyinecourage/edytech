<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\LegalPages;

class LegalPageController extends Controller
{
    public function show(string $page)
    {
        abort_unless(LegalPages::exists($page), 404);

        return view('public.legal', [
            'slug' => $page,
            'page' => LegalPages::PAGES[$page],
            'body' => LegalPages::render($page),
        ]);
    }
}
