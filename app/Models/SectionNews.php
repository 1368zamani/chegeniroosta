<?php

namespace App\Models;

use App\Models\Concerns\HasStats;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionNews extends Model
{
    use HasStats;

    protected $table = 'section_news';

    protected $fillable = [
        'section_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'is_pinned',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SectionNewsImage::class, 'news_id')->orderBy('sort_order');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
