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

    /**
     * The approved public chimney model slugs per official catalogue:
     * 1. GALAXY 90/75/60 CM BLDC+
     * 2. GALAXY 90/75/60 CM BLDC
     * 3. GOLD 90/75/60 BLDC
     */
    public const PUBLIC_MODEL_SLUGS = [
        'preptora-galaxy-90-curve-chimney',
        'preptora-galaxy-60-t-shape-chimney',
        'preptora-sleek-incline-90-chimney',
        'galaxy-90-75-60-cm-bldc-plus',
        'galaxy-90-75-60-cm-bldc',
        'gold-90-75-60-bldc',
    ];

    public const PUBLIC_MODEL_IDS = [1, 2, 3];

    /**
     * Scope a query to only include the 3 approved catalogue chimney model families.
     * Restricts public visibility at backend/query level across the entire site.
     */
    public function scopePubliclyVisible($query)
    {
        return $query->where('is_active', true)
                     ->where(function ($q) {
                         $q->whereIn('id', self::PUBLIC_MODEL_IDS)
                           ->orWhereIn('slug', self::PUBLIC_MODEL_SLUGS);
                     });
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
