<?php

namespace Tests\Feature;

use App\Support\ImageUploader;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ImageUploaderTest extends TestCase
{
    private string $testFolder = 'test-image-uploader';

    /** @var array<int, string> */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $tempFile) {
            if (is_file($tempFile)) {
                @unlink($tempFile);
            }
        }
        $this->tempFiles = [];

        $testDir = public_path('uploads/' . $this->testFolder);
        if (File::isDirectory($testDir)) {
            File::deleteDirectory($testDir);
        }

        parent::tearDown();
    }

    public function test_large_landscape_image_is_resized_to_max_1600px_and_compressed(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension is required.');
        }

        $file = UploadedFile::fake()->image('landscape.jpg', 2400, 1800);

        $storedPath = ImageUploader::upload($file, $this->testFolder);
        $fullPath = public_path(ltrim($storedPath, '/'));

        $this->assertStringStartsWith('/uploads/' . $this->testFolder . '/', $storedPath);
        $this->assertFileExists($fullPath);

        if (function_exists('imagewebp') && (imagetypes() & IMG_WEBP) !== 0) {
            $this->assertStringEndsWith('.webp', $storedPath);
        }

        [$width, $height] = getimagesize($fullPath);
        $this->assertSame(1600, $width);
        $this->assertSame(1200, $height);
    }

    public function test_large_portrait_transparent_png_preserves_aspect_ratio_and_alpha(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension is required.');
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'alpha_png_');
        $this->assertNotFalse($tempPath);
        $pngPath = $tempPath . '.png';
        @unlink($tempPath);
        $this->tempFiles[] = $pngPath;

        $img = imagecreatetruecolor(1200, 2400);
        imagealphablending($img, false);
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefilledrectangle($img, 0, 0, 1199, 2399, $transparent);
        $opaqueBlue = imagecolorallocatealpha($img, 30, 144, 255, 0);
        imagefilledrectangle($img, 300, 600, 900, 1800, $opaqueBlue);
        imagepng($img, $pngPath);
        imagedestroy($img);

        $uploaded = new UploadedFile($pngPath, 'logo.png', 'image/png', null, true);

        $storedPath = ImageUploader::upload($uploaded, $this->testFolder);
        $fullPath = public_path(ltrim($storedPath, '/'));

        $this->assertFileExists($fullPath);

        [$width, $height, $type] = getimagesize($fullPath);
        $this->assertSame(800, $width);
        $this->assertSame(1600, $height);

        $decoded = match ($type) {
            IMAGETYPE_WEBP => imagecreatefromwebp($fullPath),
            IMAGETYPE_PNG => imagecreatefrompng($fullPath),
            default => false,
        };
        $this->assertNotFalse($decoded);

        try {
            $cornerAlpha = (imagecolorat($decoded, 5, 5) >> 24) & 0x7F;
            $centerAlpha = (imagecolorat($decoded, 400, 800) >> 24) & 0x7F;

            $this->assertGreaterThanOrEqual(120, $cornerAlpha, 'Transparent corner should remain transparent.');
            $this->assertLessThanOrEqual(5, $centerAlpha, 'Opaque center should remain opaque.');
        } finally {
            imagedestroy($decoded);
        }
    }

    public function test_small_image_is_not_upscaled_and_old_path_is_deleted(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension is required.');
        }

        $firstPath = ImageUploader::upload(
            UploadedFile::fake()->image('first.png', 640, 480),
            $this->testFolder
        );
        $firstFullPath = public_path(ltrim($firstPath, '/'));
        $this->assertFileExists($firstFullPath);

        $secondPath = ImageUploader::upload(
            UploadedFile::fake()->image('second.png', 640, 480),
            $this->testFolder,
            $firstPath
        );
        $secondFullPath = public_path(ltrim($secondPath, '/'));

        $this->assertFileDoesNotExist($firstFullPath);
        $this->assertFileExists($secondFullPath);

        [$width, $height] = getimagesize($secondFullPath);
        $this->assertSame(640, $width);
        $this->assertSame(480, $height);
    }

    public function test_undecodable_file_falls_back_safely_to_raw_move_and_deletes_old_path(): void
    {
        $oldPath = ImageUploader::upload(
            UploadedFile::fake()->image('existing.jpg', 400, 300),
            $this->testFolder
        );
        $oldFullPath = public_path(ltrim($oldPath, '/'));
        $this->assertFileExists($oldFullPath);

        $corruptFile = UploadedFile::fake()->createWithContent('corrupt.jpg', 'not-a-valid-image-binary');

        $storedPath = ImageUploader::upload($corruptFile, $this->testFolder, $oldPath);
        $storedFullPath = public_path(ltrim($storedPath, '/'));

        $this->assertStringStartsWith('/uploads/' . $this->testFolder . '/', $storedPath);
        $this->assertFileExists($storedFullPath);
        $this->assertFileDoesNotExist($oldFullPath);
        $this->assertSame('not-a-valid-image-binary', file_get_contents($storedFullPath));
    }
}
