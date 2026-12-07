<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TrainingApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingApplicationController extends Controller
{
    public function create()
    {
        return view('public.training.apply');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'location' => ['nullable', 'string', 'max:120'],
            'experience_level' => ['required', 'in:beginner,some-experience,working-technician'],
            'motivation' => ['required', 'string', 'min:20', 'max:3000'],
            'availability' => ['nullable', 'string', 'max:120'],
            'website' => ['prohibited'],
        ]);

        unset($data['website']);

        $application = TrainingApplication::create([
            ...$data,
            'reference' => 'ET-TRN-'.now()->format('ym').'-'.Str::upper(Str::random(6)),
            'status' => 'pending',
        ]);

        return redirect()->route('training.apply.thanks')
            ->with('training_application_reference', $application->reference);
    }

    public function thanks(Request $request)
    {
        $reference = $request->session()->get('training_application_reference');

        abort_unless($reference, 404);

        return view('public.training.thanks', compact('reference'));
    }
}
