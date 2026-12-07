<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['display_name', 'feedback', 'rating', 'reviewed_on', 'image', 'is_approved'];

    protected function casts(): array
    {
        return [
            'reviewed_on' => 'date',
            'is_approved' => 'boolean',
        ];
    }

    /** Only approved testimonials may ever appear publicly. */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
