<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BikeReview extends Model
{
    public const CATEGORIES = [
        'scooter' => 'Scooter',
        'sport' => 'Sport Bike',
        'cruiser' => 'Cruiser',
        'dirt' => 'Dirt Bike',
        'bicycle' => 'Bicycle',
    ];

    public const STATUSES = [
        'under_review' => 'Under Review',
        'published' => 'Published',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'user_id',
        'status',
        'bike_name',
        'slug',
        'brand',
        'category',
        'year',
        'engine_cc',
        'weight_kg',
        'top_speed_kmh',
        'horsepower',
        'torque_nm',
        'mileage_kmpl',
        'price',
        'currency',
        'rating',
        'category_ratings',
        'title',
        'body',
        'pros',
        'cons',
        'ownership',
        'photo_path',
        'photo_name',
    ];

    protected function casts(): array
    {
        return [
            'category_ratings' => 'array',
            'pros' => 'array',
            'cons' => 'array',
            'rating' => 'float',
            'price' => 'float',
            'horsepower' => 'float',
            'torque_nm' => 'float',
            'mileage_kmpl' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (BikeReview $review) {
            if (empty($review->slug)) {
                $base = Str::slug($review->bike_name) ?: 'bike';
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i;
                    $i++;
                }
                $review->slug = $slug;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public static function categoryImage(string $category): string
    {
        $file = array_key_exists($category, self::CATEGORIES)
            ? "images/categories/{$category}.svg"
            : 'images/bikenix-logo.svg';

        return asset($file);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }

    public function displayImage(): string
    {
        return $this->photoUrl() ?: self::categoryImage($this->category);
    }

    public function formattedPrice(): string
    {
        if ($this->price === null) {
            return 'N/A';
        }

        return '$'.number_format((float) $this->price, 0);
    }
}
