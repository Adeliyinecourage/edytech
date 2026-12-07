<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::active()
            ->with(['services' => fn ($q) => $q->published()->ordered()])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($c) => $c->services->isNotEmpty());

        return view('public.services.index', compact('categories'));
    }

    public function show(string $slug)
    {
        // Unpublished or archived services must 404 publicly.
        $service = Service::published()->with('category')->where('slug', $slug)->firstOrFail();

        $related = Service::published()
            ->where('service_category_id', $service->service_category_id)
            ->whereKeyNot($service->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('public.services.show', compact('service', 'related'));
    }
}
