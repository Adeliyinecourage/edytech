<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function create()
    {
        return view('public.contact');
    }

    public function store(StoreContactRequest $request)
    {
        ContactMessage::create($request->safe()->except('website'));

        return redirect()->route('contact.create')->with('status', 'Thank you. Your message has been sent and we will get back to you soon.');
    }
}
