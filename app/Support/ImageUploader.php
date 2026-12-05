<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Store an uploaded image under public/uploads/{folder} and return its public path.
     */
    public static function upload(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        $cleanFolder = trim($folder, '/');
        $targetDir = public_path('uploads/' . $cleanFolder);

        File::ensureDirectoryExists($targetDir);

        $extension = $file->extension() ?: $file->getClientOriginalExtension() ?: 'png';
        $filename = Str::random(20) . '.' . strtolower($extension);

        $file->move($targetDir, $filename);

        if ($oldPath !== null) {
            static::delete($oldPath);
        }

        return '/uploads/' . $cleanFolder . '/' . $filename;
    }

    /**
     * Delete a previously uploaded file if it resides inside public/uploads.
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/')) {
            return;
        }

        $fullPath = public_path(ltrim($path, '/'));

        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
