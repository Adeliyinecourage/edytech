<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Mail\BookingReceivedMail;
use App\Mail\BookingStatusMail;
use App\Mail\ContactMessageAlertMail;
use App\Mail\NewBookingAlertMail;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Central place for outgoing email. A mail problem (bad SMTP config, broken
 * queue) must never lose a booking or show the visitor an error, so every send
 * is wrapped: failures are reported to the log and the request carries on.
 */
class Notifier
{
    /** Statuses that trigger a customer email. */
    public const CUSTOMER_STATUSES = [
        BookingStatus::AppointmentScheduled,
        BookingStatus::AwaitingDevice,
        BookingStatus::Cancelled,
    ];

    public function bookingSubmitted(Booking $booking): void
    {
        if ($booking->email) {
            $this->send($booking->email, new BookingReceivedMail($booking));
        }

        if ($staff = $this->staffAddress()) {
            $this->send($staff, new NewBookingAlertMail($booking));
        }
    }

    public function bookingStatusChanged(Booking $booking, BookingStatus $status): void
    {
        if ($booking->email && in_array($status, self::CUSTOMER_STATUSES, true)) {
            $this->send($booking->email, new BookingStatusMail($booking, $status));
        }
    }

    public function contactReceived(ContactMessage $contact): void
    {
        if ($staff = $this->staffAddress()) {
            $this->send($staff, new ContactMessageAlertMail($contact));
        }
    }

    /** Staff alert address: the dedicated setting, else the public email. */
    private function staffAddress(): ?string
    {
        $address = Setting::get('notification_email') ?: Setting::get('email');

        return $address ?: null;
    }

    private function send(string $to, $mailable): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
