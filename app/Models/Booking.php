<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference', 'customer_id', 'service_id', 'customer_name', 'phone', 'email',
        'device_brand', 'device_model', 'problem_description', 'preferred_contact_method',
        'preferred_date', 'status', 'assigned_to', 'repair_job_ref', 'converted_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'preferred_date' => 'date',
            'converted_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(BookingNote::class)->latest();
    }

    public function history(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class)->latest('id');
    }
}
