<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BikeStory extends Model
{
    public const STATUSES = [
        'live' => 'Live',
        'taken_down' => 'Taken Down',
    ];

    protected $fillable = [
        'user_id',
        'status',
        'title',
        'slug',
        'bike_name',
        'body',
        'photo_path',
        'photo_name',
    ];

    protected static function booted(): void
    {
        static::creating(function (BikeStory $story) {
            if (empty($story->slug)) {
                $base = Str::slug($story->title) ?: 'story';
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i;
                    $i++;
                }
                $story->slug = $slug;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeLive($query)
    {
        return $query->where('status', 'live');
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }

    public function displayImage(): string
    {
        return $this->photoUrl() ?: asset('images/categories/sport.svg');
    }
}
