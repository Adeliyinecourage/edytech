<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // Every figure is a live query; nothing here is hardcoded.
        $stats = [
            'Total bookings' => Booking::count(),
            'New bookings' => Booking::where('status', BookingStatus::New)->count(),
            'Open bookings' => Booking::whereIn('status', array_map(fn ($s) => $s->value, BookingStatus::open()))->count(),
            'Unread messages' => ContactMessage::where('is_read', false)->count(),
            'Published services' => Service::published()->count(),
            'Published FAQs' => Faq::published()->count(),
        ];

        $statusCounts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => $stats,
            'statusCounts' => $statusCounts,
            'latestBookings' => Booking::with('service')->latest()->limit(8)->get(),
            'recentActivity' => auth()->user()->can('view activity logs')
                ? ActivityLog::with('user')->latest('id')->limit(8)->get()
                : collect(),
        ]);
    }
}
