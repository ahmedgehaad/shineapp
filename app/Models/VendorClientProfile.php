<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorClientProfile extends Model
{
    protected $fillable = [
        'vendor_client_id', 'allergies', 'preferences', 'skin_hair_notes',
        'birthday', 'source', 'lifetime_value', 'last_visit_at',
    ];

    protected $casts = ['birthday' => 'date', 'last_visit_at' => 'datetime'];

    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
}
