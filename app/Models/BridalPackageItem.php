<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BridalPackageItem extends Model
{
    protected $fillable = [
        'bridal_package_id', 'title', 'description', 'sort_order',
    ];

    public function bridalPackage(): BelongsTo
    {
        return $this->belongsTo(BridalPackage::class);
    }
}
