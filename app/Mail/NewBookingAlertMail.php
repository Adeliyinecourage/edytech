<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Alert to staff when a new booking arrives. */
class NewBookingAlertMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "New booking {$this->booking->reference}: {$this->booking->device_brand} {$this->booking->device_model}");
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.new-booking-alert',
            with: ['booking' => $this->booking->loadMissing('service')],
        );
    }
}
