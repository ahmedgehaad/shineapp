<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorPackage extends Model
{
    protected $fillable = [
        'expert_id', 'name', 'type', 'description', 'session_count',
        'validity_days', 'price', 'deposit_amount', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function services(): BelongsToMany { return $this->belongsToMany(Service::class, 'vendor_package_services')->withPivot('quantity')->withTimestamps(); }
    public function memberships(): HasMany { return $this->hasMany(VendorClientMembership::class); }
}
