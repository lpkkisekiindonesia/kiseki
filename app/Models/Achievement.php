<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'description',
        'year',
        'title_ja',
        'description_ja',
        'image_path',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Get all images as an array, ensuring backward compatibility with image_path.
     *
     * @return array<string>
     */
    public function getAllImagesAttribute(): array
    {
        if (!empty($this->images) && is_array($this->images)) {
            return array_values($this->images);
        }

        if (!empty($this->image_path)) {
            return [$this->image_path];
        }

        return [];
    }
}
