<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مفاخر و شخصیت‌های روستا (شهید، روحانی، خیر، نخبه، ورزشکار، هنرمند ...)
 */
class VillageNotable extends Model
{
    protected $fillable = [
        'village_id',
        'name',
        'role',
        'bio',
        'photo',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'integer',
    ];

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}
