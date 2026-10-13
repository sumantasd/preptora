<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'model_code',
        'tagline',
        'short_description',
        'description',
        'mrp',
        'price',
        'badge',
        'main_image',
        'brochure_file',
        'warranty_summary',
        'key_features',
        'is_featured',
        'is_active',
        'display_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'mrp' => 'decimal:2',
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'key_features' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('display_order');
    }

    public function highlightSpecifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->where('is_highlight', true)->orderBy('display_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function getDisplayImageAttribute(): string
    {
        if ($this->main_image) {
            return $this->main_image;
        }

        $firstImg = $this->images()->first();
        if ($firstImg) {
            return $firstImg->image_path;
        }

        return '/images/placeholder-product.svg';
    }

    public function getFormattedPriceAttribute(): ?string
    {
        if ($this->price && $this->price > 0) {
            return '₹' . number_format($this->price, 0);
        }
        return null;
    }

    public function getFormattedMrpAttribute(): ?string
    {
        if ($this->mrp && $this->mrp > 0) {
            return '₹' . number_format($this->mrp, 0);
        }
        return null;
    }
}
