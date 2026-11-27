<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bike extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'category_id',
        'name',
        'model',
        'year',
        'registration_year',
        'km_driven',
        'fuel_type',
        'engine_cc',
        'condition',
        'price',
        'description',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(BikeImage::class);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function primaryImage()
    {
        return $this->images()->where('is_primary', true)->first()
            ?? $this->images()->first();
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->primaryImage();

        if ($image) {
            return asset('storage/' . $image->image_path);
        }

        return 'https://via.placeholder.com/400x300?text=No+Image';
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getStarsAttribute(): string
    {
        return match ($this->condition) {
            'Excellent' => '⭐⭐⭐',
            'Good' => '⭐⭐',
            'Fair' => '⭐',
            default => '❓',
        };
    }
}