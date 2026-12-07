<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', [
            'service' => new Service(['is_available' => true]),
            'categories' => ServiceCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['is_published'] = $request->user()->can('publish services') ? $request->boolean('is_published') : false;

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('services', 'public');
        }

        $service = Service::create($data);
        Activity::log('service.created', $service, ['title' => $service->title]);

        return redirect()->route('admin.services.index')->with('status', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => ServiceCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $service);

        if ($request->user()->can('publish services')) {
            $data['is_published'] = $request->boolean('is_published');
        }

        if ($request->hasFile('main_image')) {
            $newImage = $request->file('main_image')->store('services', 'public');
            if ($service->main_image) {
                Storage::disk('public')->delete($service->main_image);
            }
            $data['main_image'] = $newImage;
        }

        $service->update($data);
        Activity::log('service.updated', $service, ['title' => $service->title]);

        return redirect()->route('admin.services.index')->with('status', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        Activity::log('service.archived', $service, ['title' => $service->title]);

        return redirect()->route('admin.services.index')->with('status', 'Service archived.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        // Accept a human-readable slug and normalize it before alpha_dash validation.
        // This avoids rejecting values such as “iPhone Screen Repair” when they can
        // safely become “iphone-screen-repair”.
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }

        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', 'alpha_dash', Rule::unique('services', 'slug')->ignore($service?->id)],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'common_problems' => ['nullable', 'string'],
            'symptoms' => ['nullable', 'string'],
            'repair_approach' => ['nullable', 'string'],
            'estimated_duration' => ['nullable', 'string', 'max:190'],
            'starting_price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'price_note' => ['nullable', 'string', 'max:190'],
            'warranty_info' => ['nullable', 'string'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:max_width=2400,max_height=2400'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        unset($data['main_image']);

        $data['slug'] = Str::slug($data['slug'] ?: $data['title']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_available'] = $request->boolean('is_available');

        $exists = Service::withTrashed()->where('slug', $data['slug'])->when($service, fn ($q) => $q->whereKeyNot($service->id))->exists();
        if ($exists) {
            $data['slug'] .= '-'.Str::lower(Str::random(4));
        }

        return $data;
    }
}
