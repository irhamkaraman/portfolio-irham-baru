<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    /**
     * Route model binding memakai slug (bukan id) agar URL publik
     * /blog/{blog:slug} tidak mengekspos ID numerik.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'content',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];
}
