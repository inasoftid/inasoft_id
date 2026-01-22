<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'category',
        'author',
        'author_bio',
        'published_at',
        'read_time',
        'tags',
        'featured_image',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'read_time' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the route key for implicit route model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
