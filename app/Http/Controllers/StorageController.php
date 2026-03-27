<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class StorageController extends Controller
{
    /**
     * Store an image in multiple sizes and return the base path.
     *
     * @param  UploadedFile  $file
     * @param  string        $folder  e.g. 'items', 'avatars'
     * @return string        relative path stored (e.g. 'items/abc123.webp')
     */
    public function storeImage(UploadedFile $file, string $folder = 'uploads'): string
    {
        $filename  = Str::uuid() . '.webp';
        $basePath  = "{$folder}/{$filename}";
        $thumbPath = "{$folder}/thumb_{$filename}";

        // Full size (max 1200px wide)
        $image = Image::read($file->getRealPath())
            ->scaleDown(width: 1200)
            ->toWebp(quality: 85);

        Storage::disk('public')->put($basePath, $image);

        // Thumbnail (300px wide)
        $thumb = Image::read($file->getRealPath())
            ->scaleDown(width: 300)
            ->toWebp(quality: 80);

        Storage::disk('public')->put($thumbPath, $thumb);

        return $basePath;
    }

    /**
     * Delete an image and its thumbnail from storage.
     */
    public function deleteImage(string $path): void
    {
        if (! $path) {
            return;
        }

        $dir      = dirname($path);
        $basename = basename($path);

        Storage::disk('public')->delete($path);
        Storage::disk('public')->delete("{$dir}/thumb_{$basename}");
    }
}
