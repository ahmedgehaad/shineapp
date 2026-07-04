<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpertApplication extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'city', 'area',
        'years_experience', 'specialties', 'portfolio_url', 'bio', 'status',
    ];

    protected $casts = [
        'specialties' => 'array',
    ];
}
