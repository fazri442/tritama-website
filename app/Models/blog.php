<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = [
        'title_blog',
        'slug_blog',
        'content_blog',
        'image_blog',
        'author_blog',
        'status',
    ];
}
