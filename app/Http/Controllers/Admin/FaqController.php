<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Support\Activity;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $faqs = Faq::with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('question', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('faq_category_id', $request->integer('category')))
            ->ordered()
            ->paginate(25)
            ->withQueryString();

        return view('admin.faqs.index', [
            'faqs' => $faqs,
            'categories' => FaqCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.faqs.form', [
            'faq' => new Faq(['is_published' => false]),
            'categories' => FaqCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_published'] = $request->user()->can('publish faqs') ? $request->boolean('is_published') : false;

        $faq = Faq::create($data);
        Activity::log('faq.created', $faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ created.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
            'categories' => FaqCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $this->validated($request);

        if ($request->user()->can('publish faqs')) {
            $data['is_published'] = $request->boolean('is_published');
        }

        $faq->update($data);
        Activity::log('faq.updated', $faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ updated.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        Activity::log('faq.deleted', $faq, ['question' => $faq->question]);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
