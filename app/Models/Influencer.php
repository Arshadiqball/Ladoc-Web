<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Influencer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'location',
        'bio',
        'instagram',
        'facebook',
        'twitter',
        'tiktok',
        'status',
        'order',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($influencer) {
            if (empty($influencer->slug)) {
                $influencer->slug = Str::slug($influencer->name);
            }
        });
    }
}
