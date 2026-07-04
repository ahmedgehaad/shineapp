<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VendorClient extends Model
{
    protected $fillable = [
        'expert_id', 'name', 'phone', 'email', 'notes',
        'source', 'total_visits', 'total_spent', 'last_visit_at',
    ];

    protected $casts = ['last_visit_at' => 'date', 'total_spent' => 'decimal:2'];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(VendorAppointment::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(VendorClientProfile::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(VendorClientMembership::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(VendorClientMedia::class);
    }

    public function posSales(): HasMany
    {
        return $this->hasMany(VendorPosSale::class);
    }
}
