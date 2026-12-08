<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Activity;
use App\Support\LegalPages;
use Illuminate\Http\Request;

class LegalPageController extends Controller
{
    public function index()
    {
        $pages = [];
        foreach (LegalPages::PAGES as $slug => $page) {
            $pages[$slug] = [
                ...$page,
                'reviewed' => LegalPages::isReviewed($slug),
                'updated_at' => Setting::query()->where('key', $page['key'])->value('updated_at'),
            ];
        }

        return view('admin.legal-pages.index', compact('pages'));
    }

    public function edit(string $page)
    {
        abort_unless(LegalPages::exists($page), 404);
        $definition = LegalPages::PAGES[$page];

        return view('admin.legal-pages.edit', [
            'slug' => $page,
            'page' => $definition,
            'content' => LegalPages::content($page),
        ]);
    }

    public function update(Request $request, string $page)
    {
        abort_unless(LegalPages::exists($page), 404);
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:50', 'max:50000'],
        ]);
        $key = LegalPages::PAGES[$page]['key'];
        Setting::put($key, trim($validated['content']), 'legal');
        Activity::log('legal_page.updated', null, ['page' => $page]);

        return redirect()->route('admin.legal-pages.index')->with('status', LegalPages::PAGES[$page]['title'].' saved.');
    }
}
