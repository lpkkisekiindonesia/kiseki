<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loker extends Model
{
    protected $fillable = [
        'title',
        'title_ja',
        'company',
        'location',
        'location_ja',
        'type',
        'salary',
        'description',
        'description_ja',
        'requirements',
        'requirements_ja',
        'is_active',
    ];
}
