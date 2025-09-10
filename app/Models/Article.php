<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'url',
        'summary',
        'content',
        'source',
        'author',
        'category',
        'language',
        'published_at',
        'scraped_at',
        'meta',
        'multimedia'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'scraped_at' => 'datetime',
        'meta' => 'array',
        'multimedia' => 'array',
    ];
}
