<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'avatar_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function bikeReviews(): HasMany
    {
        return $this->hasMany(BikeReview::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteBikes(): BelongsToMany
    {
        return $this->belongsToMany(BikeReview::class, 'favorites')->withTimestamps();
    }

    public function hasFavorited(BikeReview $review): bool
    {
        return $this->favorites()->where('bike_review_id', $review->id)->exists();
    }

    public function bikeStories(): HasMany
    {
        return $this->hasMany(BikeStory::class);
    }
}
