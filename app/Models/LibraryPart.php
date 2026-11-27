<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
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
        ];
    }

    /**
     * Get the formatted price.
     */
    public function getFormattedPriceAttribute()
    {
        if ($this->price) {
            return $this->currency . ' ' . number_format($this->price, 2);
        }
        return null;
    }

    /**
     * Resolve both uploaded images and repository-backed seed images.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && Str::startsWith($this->image_path, ['/images/', 'images/'])) {
            $relativePath = ltrim($this->image_path, '/');
            $absolutePath = public_path($relativePath);

            if (is_file($absolutePath) && filesize($absolutePath) > 0) {
                return asset($relativePath);
            }
        }

        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }

        return asset('images/components/component-fallback.png');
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

}
