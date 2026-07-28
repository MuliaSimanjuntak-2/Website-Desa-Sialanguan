<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use HasPublicImage;

    protected $fillable = [
        'category',
        'title',
        'image_path',
        'short_description',
        'description',
    ];
}
