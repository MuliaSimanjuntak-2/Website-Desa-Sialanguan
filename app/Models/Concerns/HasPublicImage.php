<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasPublicImage
{
    public function imageUrl(): string
    {
        $path = (string) ($this->image_path ?? '');

        if ($path === '') {
            return asset('images/default-village.jpg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::url($path);
    }
}
