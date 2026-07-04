<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class VendorImageProcessor
{
    public const SERVICE_PRESET = 'service';
    public const PORTFOLIO_PRESET = 'portfolio';

    public function process(UploadedFile $file, string $preset, string $effect = 'balanced'): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('GD extension is required to process images.');
        }

        [$width, $height] = $this->dimensionsFor($preset);
        $source = $this->createSource($file);
        $source = $this->orientate($source, $file);

        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);
        $scale = max($width / $srcWidth, $height / $srcHeight);
        $cropWidth = (int) round($width / $scale);
        $cropHeight = (int) round($height / $scale);
        $srcX = max(0, (int) floor(($srcWidth - $cropWidth) / 2));
        $srcY = max(0, (int) floor(($srcHeight - $cropHeight) / 2));

        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $width, $height, $cropWidth, $cropHeight);
        imagedestroy($source);

        $this->applyEffect($canvas, $effect);

        $directory = $preset === self::PORTFOLIO_PRESET ? 'vendor-portfolio' : 'vendor-services';
        $path = $directory.'/'.Str::uuid().'.jpg';
        $absolutePath = Storage::disk('public')->path($path);

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        imagejpeg($canvas, $absolutePath, 86);
        imagedestroy($canvas);

        return $path;
    }

    private function dimensionsFor(string $preset): array
    {
        return match ($preset) {
            self::PORTFOLIO_PRESET => [1080, 1080],
            default => [1200, 800],
        };
    }

    private function createSource(UploadedFile $file): \GdImage
    {
        $path = $file->getRealPath();
        $mime = $file->getMimeType();

        return match ($mime) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($path),
            'image/png' => imagecreatefrompng($path),
            'image/webp' => imagecreatefromwebp($path),
            'image/gif' => imagecreatefromgif($path),
            default => throw new RuntimeException('Unsupported image type.'),
        };
    }

    private function orientate(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data') || ! in_array($file->getMimeType(), ['image/jpeg', 'image/jpg'], true)) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());
        $orientation = $exif['Orientation'] ?? null;

        return match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }

    private function applyEffect(\GdImage $image, string $effect): void
    {
        match ($effect) {
            'bright' => $this->bright($image),
            'warm' => $this->warm($image),
            'soft' => $this->soft($image),
            'clean' => $this->clean($image),
            default => $this->balanced($image),
        };
    }

    private function balanced(\GdImage $image): void
    {
        imagefilter($image, IMG_FILTER_BRIGHTNESS, 4);
        imagefilter($image, IMG_FILTER_CONTRAST, -5);
    }

    private function bright(\GdImage $image): void
    {
        imagefilter($image, IMG_FILTER_BRIGHTNESS, 10);
        imagefilter($image, IMG_FILTER_CONTRAST, -3);
    }

    private function warm(\GdImage $image): void
    {
        imagefilter($image, IMG_FILTER_BRIGHTNESS, 5);
        imagefilter($image, IMG_FILTER_CONTRAST, -6);
        imagefilter($image, IMG_FILTER_COLORIZE, 12, 6, -8, 86);
    }

    private function soft(\GdImage $image): void
    {
        imagefilter($image, IMG_FILTER_BRIGHTNESS, 5);
        imagefilter($image, IMG_FILTER_CONTRAST, 6);
        imagefilter($image, IMG_FILTER_SMOOTH, 3);
    }

    private function clean(\GdImage $image): void
    {
        imagefilter($image, IMG_FILTER_BRIGHTNESS, 2);
        imagefilter($image, IMG_FILTER_CONTRAST, -9);
    }
}
