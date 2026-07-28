<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;

class VillageHistory extends Model
{
    use HasPublicImage;

    protected $fillable = [
        'title',
        'body',
        'image_path',
    ];
}
