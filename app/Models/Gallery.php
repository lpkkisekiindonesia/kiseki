<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'title_ja', 'image_path', 'images', 'description', 'description_ja', 'date'];

    protected $casts = [
        'images' => 'array',
        'date' => 'date',
    ];
}
