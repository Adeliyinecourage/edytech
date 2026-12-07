<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class BookingReferenceGenerator
{
    /**
     * Produce the next reference, e.g. EDY-2026-00001.
     *
     * Must be called inside the same DB transaction that saves the booking so the
     * counter row lock is held until the booking exists. The lock makes concurrent
     * submissions queue up instead of receiving the same number.
     */
    public function next(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        // Make sure the year's counter row exists (no-op if it already does, and
        // safe if two requests race to create it), then lock it and increment.
        DB::table('reference_counters')->insertOrIgnore(['year' => $year, 'last_number' => 0]);

        $row = DB::table('reference_counters')->where('year', $year)->lockForUpdate()->first();
        $number = $row->last_number + 1;

        DB::table('reference_counters')->where('year', $year)->update(['last_number' => $number]);

        return sprintf('EDY-%d-%05d', $year, $number);
    }
}
