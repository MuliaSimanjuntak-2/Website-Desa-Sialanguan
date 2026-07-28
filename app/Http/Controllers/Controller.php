<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function imagePath(Request $request, string $folder, ?string $currentPath = null): ?string
    {
        if ($request->hasFile('image_file')) {
            return $request->file('image_file')->store($folder, 'public');
        }

        if ($request->filled('image_url')) {
            return $request->string('image_url')->toString();
        }

        return $currentPath;
    }
}
