<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class LibraryPart extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'specifications',
        'image_path',
        'manufacturer',
        'model_number',
        'price',
        'currency',
        'is_featured',
        'is_available',
        'stock_quantity',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($part) {
            if (empty($part->slug)) {
                $part->slug = Str::slug($part->name);
            }
        });
    }

    /**
     * Scope a query to only include available parts.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope a query to only include featured parts.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to filter by manufacturer.
     */
    public function scopeByManufacturer($query, $manufacturer)
    {
        return $query->where('manufacturer', $manufacturer);
    }

    /**
     * Get the formatted price with currency symbol.
     */
    public function getFormattedPriceAttribute()
    {
        if (!$this->price) {
            return 'N/A';
        }

        $currencySymbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'PHP' => '₱',
        ];

        $symbol = $currencySymbols[$this->currency] ?? $this->currency . ' ';

        return $symbol . number_format($this->price, 2);
    }

    /**
     * Toggle the featured status.
     */
    public function toggleFeatured()
    {
        $this->update(['is_featured' => !$this->is_featured]);
    }

    /**
     * Toggle the availability status.
     */
    public function toggleAvailability()
    {
        $this->update(['is_available' => !$this->is_available]);
    }

    /**
     * Check if the part is in stock.
     */
    public function isInStock()
    {
        return $this->is_available && $this->stock_quantity > 0;
    }
}