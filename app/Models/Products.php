<?php
// app/Models/Products.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'stock',
        'fan_type',
        'brand',
        'model_number',
        'blade_size',
        'rpm',
        'wattage',
        'voltage',
        'number_of_blades',
        'color',
        'material',
        'has_remote',
        'has_light',
        'is_energy_star',
        'warranty_years',
        'image',
        'gallery_images',
        'is_featured',
        'status',   // 0 = active/visible, 1 = soft-deleted/hidden
    ];

    protected $casts = [
        'price'            => 'decimal:2',
        'sale_price'       => 'decimal:2',
        'stock'            => 'integer',
        'blade_size'       => 'integer',
        'rpm'              => 'integer',
        'wattage'          => 'integer',
        'voltage'          => 'integer',
        'number_of_blades' => 'integer',
        'warranty_years'   => 'integer',
        'has_remote'       => 'boolean',
        'has_light'        => 'boolean',
        'is_energy_star'   => 'boolean',
        'is_featured'      => 'boolean',
        'status'           => 'integer',  // 0 = visible, 1 = soft-deleted
        'gallery_images'   => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            // New products are always active (status = 0)
            if (!isset($product->status)) {
                $product->status = 0;
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    /**
     * status = 0 → Active, shown on frontend.
     * Use this on ALL public-facing queries.
     */
    public function scopeVisible($query)
    {
        return $query->where('status', 0);
    }

    /**
     * status = 1 → Soft-deleted, hidden from frontend.
     * Row stays in database. Use this in admin to list deleted products.
     */
    public function scopeDeleted($query)
    {
        return $query->where('status', 1);
    }

    // Keep scopeActive as alias for scopeVisible (used in routes/web.php welcome page)
    public function scopeActive($query)
    {
        return $query->where('status', 0);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('fan_type', $type);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /** Returns true if this product is visible on the frontend (status = 0). */
    public function isVisible(): bool
    {
        return $this->status === 0;
    }

    /** Returns true if this product has been soft-deleted (status = 1). */
    public function isSoftDeleted(): bool
    {
        return $this->status === 1;
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    public function getFormattedSalePriceAttribute()
    {
        return $this->sale_price ? '₹' . number_format($this->sale_price, 2) : null;
    }

    public function getInrPriceAttribute()
    {
        return '₹ ' . number_format($this->price, 0);
    }

    public function getInrSalePriceAttribute()
    {
        return $this->sale_price ? '₹ ' . number_format($this->sale_price, 0) : null;
    }

    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    public function getFanTypeLabelAttribute()
    {
        return ucfirst($this->fan_type) . ' Fan';
    }

    /** Human-readable status label. */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 0 ? 'Active' : 'Deleted';
    }
}
