<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'old_price',
        'stock',
        'condition',
        'icon',
        'image',
        'location',
        'status',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? route('media.product', $this->image) : null;
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user && $this->seller_id === $user->id;
    }

    public static function makeSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'product';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
