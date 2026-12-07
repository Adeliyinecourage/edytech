<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Alert to staff when someone uses the contact form. */
class ContactMessageAlertMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $contact)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        // Reply goes straight to the sender. Subject is user-supplied, so strip newlines.
        return new Envelope(
            subject: 'Website message: '.preg_replace('/\s+/', ' ', $this->contact->subject),
            replyTo: [$this->contact->email],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.contact-alert', with: ['contact' => $this->contact]);
    }
}
