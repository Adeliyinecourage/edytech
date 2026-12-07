<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingApplication extends Model
{
    protected $fillable = [
        'reference', 'full_name', 'email', 'phone', 'location',
        'experience_level', 'motivation', 'availability', 'status', 'admin_notes',
    ];
}
