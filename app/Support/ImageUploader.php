<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageUploader
{
    private const MAX_DIMENSION = 1600;

    private const WEBP_QUALITY = 82;

    private const JPEG_QUALITY = 82;

    private const PNG_COMPRESSION = 7;

    /**
     * Store an uploaded image under public/uploads/{folder} and return its public path.
     *
     * Large images (> 1600px on either side) are resized while preserving aspect ratio
     * and alpha transparency, then compressed via PHP GD. Falls back safely to a raw
     * file move when GD is unavailable or decoding/encoding fails.
     */
    public static function upload(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        $cleanFolder = trim($folder, '/');
        $targetDir = public_path('uploads/' . $cleanFolder);

        File::ensureDirectoryExists($targetDir);

        $filename = static::processAndStoreWithGd($file, $targetDir);

        if ($filename === null) {
            $extension = $file->extension() ?: $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::random(20) . '.' . strtolower($extension);
            $file->move($targetDir, $filename);
        }

        if ($oldPath !== null) {
            static::delete($oldPath);
        }

        return '/uploads/' . $cleanFolder . '/' . $filename;
    }

    /**
     * Decode, resize (if larger than MAX_DIMENSION), and compress an image with GD.
     */
    private static function processAndStoreWithGd(UploadedFile $file, string $targetDir): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $sourcePath = $file->getRealPath();
        if (! $sourcePath || ! is_file($sourcePath)) {
            return null;
        }

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false) {
            return null;
        }

        [$width, $height, $imageType] = $imageInfo;
        if ($width <= 0 || $height <= 0) {
            return null;
        }

        $source = match ($imageType) {
            IMAGETYPE_JPEG => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($sourcePath) : false,
            IMAGETYPE_PNG => function_exists('imagecreatefrompng') ? @imagecreatefrompng($sourcePath) : false,
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if ($source === false) {
            return null;
        }

        $canvas = null;

        try {
            if ($imageType === IMAGETYPE_JPEG) {
                $source = static::applyExifOrientation($source, $sourcePath);
                $width = imagesx($source);
                $height = imagesy($source);
            }

            if (! imageistruecolor($source) && function_exists('imagepalettetotruecolor')) {
                imagepalettetotruecolor($source);
            }

            $working = $source;

            if ($width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
                $ratio = min(self::MAX_DIMENSION / $width, self::MAX_DIMENSION / $height);
                $newWidth = max(1, (int) round($width * $ratio));
                $newHeight = max(1, (int) round($height * $ratio));

                $canvas = imagecreatetruecolor($newWidth, $newHeight);
                if ($canvas === false) {
                    return null;
                }

                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);

                if (! imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height)) {
                    return null;
                }

                $working = $canvas;
            } else {
                imagealphablending($working, false);
                imagesavealpha($working, true);
            }

            return static::encodeImage($working, $imageType, $targetDir);
        } finally {
            if ($canvas instanceof \GdImage || is_resource($canvas)) {
                imagedestroy($canvas);
            }

            if ($source instanceof \GdImage || is_resource($source)) {
                imagedestroy($source);
            }
        }
    }

    /**
     * Auto-rotate JPEG images according to EXIF orientation when available.
     */
    private static function applyExifOrientation(\GdImage $image, string $sourcePath): \GdImage
    {
        if (! function_exists('exif_read_data') || ! function_exists('imagerotate')) {
            return $image;
        }

        $exif = @exif_read_data($sourcePath);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => null,
        };

        if ($angle === null) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);
        if ($rotated === false) {
            return $image;
        }

        imagedestroy($image);

        return $rotated;
    }

    /**
     * Encode the processed GD image as WebP if supported, or fall back to PNG/JPEG.
     */
    private static function encodeImage(\GdImage $image, int $sourceType, string $targetDir): ?string
    {
        if (static::supportsWebp()) {
            $filename = Str::random(20) . '.webp';
            $targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

            if (@imagewebp($image, $targetPath, self::WEBP_QUALITY) && is_file($targetPath) && filesize($targetPath) > 0) {
                return $filename;
            }

            if (is_file($targetPath)) {
                @unlink($targetPath);
            }
        }

        if ($sourceType === IMAGETYPE_PNG && function_exists('imagepng')) {
            $filename = Str::random(20) . '.png';
            $targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;
            imagesavealpha($image, true);

            if (@imagepng($image, $targetPath, self::PNG_COMPRESSION) && is_file($targetPath) && filesize($targetPath) > 0) {
                return $filename;
            }

            if (is_file($targetPath)) {
                @unlink($targetPath);
            }
        }

        if (function_exists('imagejpeg')) {
            $filename = Str::random(20) . '.jpg';
            $targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;
            imageinterlace($image, true);

            if (@imagejpeg($image, $targetPath, self::JPEG_QUALITY) && is_file($targetPath) && filesize($targetPath) > 0) {
                return $filename;
            }

            if (is_file($targetPath)) {
                @unlink($targetPath);
            }
        }

        return null;
    }

    private static function supportsWebp(): bool
    {
        return function_exists('imagewebp') && (imagetypes() & IMG_WEBP) !== 0;
    }

    /**
     * Delete a previously uploaded file if it resides inside public/uploads.
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/') || str_contains($path, '..')) {
            return;
        }

        $uploadsRoot = realpath(public_path('uploads'));
        $fullPath = realpath(public_path(ltrim($path, '/')));

        if (! $uploadsRoot || ! $fullPath) {
            return;
        }

        $normalizedRoot = rtrim($uploadsRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (! str_starts_with($fullPath, $normalizedRoot)) {
            return;
        }

        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
