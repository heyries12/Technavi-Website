<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Tutorial extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'category',
        'difficulty_level',
        'duration_minutes',
        'video_id',
        'thumbnail_path',
        'is_published',
        'published_at',
        'view_count',
        'author_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'view_count' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tutorial) {
            if (empty($tutorial->slug)) {
                $tutorial->slug = Str::slug($tutorial->title);
            }
        });
    }

    /**
     * Get the author (user) that created the tutorial.
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope a query to only include published tutorials.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to filter by difficulty level.
     */
    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty_level', $level);
    }

    /**
     * Get the formatted duration as a human-readable string.
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration_minutes) {
            return 'N/A';
        }

        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        } else {
            return "{$minutes}m";
        }
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail_path) {
            return null;
        }

        if (Str::startsWith($this->thumbnail_path, ['/images/', 'images/'])) {
            $relativePath = ltrim($this->thumbnail_path, '/');
            $absolutePath = public_path($relativePath);

            return is_file($absolutePath) && filesize($absolutePath) > 0
                ? asset($relativePath)
                : null;
        }

        return Storage::disk('public')->exists($this->thumbnail_path)
            ? Storage::disk('public')->url($this->thumbnail_path)
            : null;
    }

    /**
     * Increment the view count.
     */
    public function incrementViews()
    {
        $this->increment('view_count');
    }

    /**
     * Toggle the published status.
     */
    public function togglePublish()
    {
        $this->update([
            'is_published' => !$this->is_published,
            'published_at' => !$this->is_published ? now() : null,
        ]);
    }
}
