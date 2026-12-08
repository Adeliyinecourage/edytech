<?php

namespace App\Support;

use App\Models\Setting;

class Consent
{
    /** The GA4 measurement ID, or null when no optional tracking is configured. */
    public static function analyticsId(): ?string
    {
        $id = trim((string) Setting::get('analytics_measurement_id', ''));

        return preg_match('/^G-[A-Z0-9]{4,15}$/', $id) ? $id : null;
    }
}
