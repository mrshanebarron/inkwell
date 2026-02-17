<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'tags' => 'array',
            'seo_data' => 'array',
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(($this->actual_word_count ?? 0) / 250));
    }
}
