<?php

namespace App\Enums;

enum BookingStatus: string
{
    case New = 'new';
    case PendingReview = 'pending_review';
    case Contacted = 'contacted';
    case AppointmentScheduled = 'appointment_scheduled';
    case AwaitingDevice = 'awaiting_device';
    case ConvertedToRepairJob = 'converted_to_repair_job';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::PendingReview => 'Pending Review',
            self::Contacted => 'Contacted',
            self::AppointmentScheduled => 'Appointment Scheduled',
            self::AwaitingDevice => 'Awaiting Device',
            self::ConvertedToRepairJob => 'Converted to Repair Job',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
            self::Rejected => 'Rejected',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-blue-100 text-blue-800',
            self::PendingReview => 'bg-amber-100 text-amber-800',
            self::Contacted, self::AppointmentScheduled, self::AwaitingDevice => 'bg-indigo-100 text-indigo-800',
            self::ConvertedToRepairJob, self::Completed => 'bg-green-100 text-green-800',
            self::Cancelled, self::Rejected => 'bg-gray-200 text-gray-700',
        };
    }

    /** Statuses that count as "open" work for dashboard figures. */
    public static function open(): array
    {
        return [
            self::New,
            self::PendingReview,
            self::Contacted,
            self::AppointmentScheduled,
            self::AwaitingDevice,
        ];
    }

    /** @return array<string,string> value => label, for form selects */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}
