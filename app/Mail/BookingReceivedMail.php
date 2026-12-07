<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Confirmation sent to the customer after they submit a booking. */
class BookingReceivedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "We received your repair request ({$this->booking->reference})");
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.booking-received',
            with: [
                'booking' => $this->booking,
                'company' => Setting::get('company_name', config('app.name')),
                'confirmation' => Setting::get('booking_confirmation_message'),
            ],
        );
    }
}
