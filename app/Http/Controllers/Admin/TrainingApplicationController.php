<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingApplication;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = TrainingApplication::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('reference', 'like', $term)
                    ->orWhere('full_name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.training-applications.index', compact('applications'));
    }

    public function show(TrainingApplication $trainingApplication)
    {
        return view('admin.training-applications.show', ['application' => $trainingApplication]);
    }

    public function update(Request $request, TrainingApplication $trainingApplication)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'reviewing', 'contacted', 'accepted', 'declined'])],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $trainingApplication->update($data);
        Activity::log('training_application.updated', $trainingApplication, ['status' => $data['status']]);

        return back()->with('status', 'Training application updated.');
    }
}
