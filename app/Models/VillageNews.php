<?php

namespace App\Models;

use App\Models\Concerns\HasStats;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VillageNews extends Model
{
    use HasStats;

    protected $table = 'village_news';

    protected $fillable = [
        'village_id',
        'user_id',
        'title',
        'slug',
        'body',
        'excerpt',
        'image',
        'is_active',
        'is_pinned',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_pinned' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VillageNewsImage::class, 'news_id')->orderBy('sort_order');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * همون content که قبلاً استفاده می‌شد
     */
    public function getContentAttribute()
    {
        return $this->body;
    }

    public function setContentAttribute($value)
    {
        $this->attributes['body'] = $value;
    }

    /**
     * Short slug for compact news URLs: /news/{id}/{shortSlug}
     */
    public function shortSlug(): string
    {
        $slug = $this->slug ?: \Illuminate\Support\Str::slug($this->title ?? '', '-', 'fa');
        $parts = array_values(array_filter(explode('-', (string) $slug), fn ($p) => $p !== ''));
        $out = implode('-', array_slice($parts, 0, 5));
        if (mb_strlen($out) > 45) {
            $out = mb_substr($out, 0, 45);
            $pos = strrpos($out, '-');
            if ($pos !== false && $pos > 15) {
                $out = substr($out, 0, $pos);
            }
        }

        return $out !== '' ? $out : 'news-' . $this->id;
    }
}
