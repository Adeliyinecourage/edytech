<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    public function index()
    {
        $categories = FaqCategory::where('is_active', true)
            ->with(['faqs' => fn ($q) => $q->published()->ordered()])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($c) => $c->faqs->isNotEmpty());

        return view('public.faqs', compact('categories'));
    }
}
