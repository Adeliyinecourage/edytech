<?php

namespace App\Mail;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Status update sent to the customer for the statuses they need to act on. */
class BookingStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking, public BookingStatus $status)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Update on your repair request {$this->booking->reference}");
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.booking-status',
            with: [
                'booking' => $this->booking,
                'status' => $this->status,
                'company' => Setting::get('company_name', config('app.name')),
                'phone' => Setting::get('phone'),
            ],
        );
    }
}
