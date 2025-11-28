<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'venue_id',
        'category_id',
        'description',
        'short_description',
        'featured_image',
        'gallery_images',
        'event_date',
        'event_time',
        'end_date',
        'end_time',
        'location',
        'address',
        'price',
        'ticket_url',
        'meta_title',
        'meta_description',
        'status',
        'is_featured',
        'is_trending',
        'views',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'event_date' => 'date',
        'end_date' => 'date',
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
            }
        });
    }

    /**
     * Get the category name
     */
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'General';
    }

    /**
     * Get the venue that owns the event.
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Get the category that owns the event.
     */
    public function category()
    {
        return $this->belongsTo(EventCategory::class);
    }

    /**
     * Scope a query to only include featured events.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include trending events.
     */
    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }

    /**
     * Scope a query to only include published events.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now());
    }

    /**
     * Scope for active events
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
