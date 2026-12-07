<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Services\Notifier;

class ContactController extends Controller
{
    public function create()
    {
        return view('public.contact');
    }

    public function store(StoreContactRequest $request, Notifier $notifier)
    {
        $contact = ContactMessage::create($request->safe()->except('website'));
        $notifier->contactReceived($contact);

        return redirect()->route('contact.create')->with('status', 'Thank you. Your message has been sent and we will get back to you soon.');
    }
}
