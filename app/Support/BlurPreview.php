<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Throwable;

class BlurPreview
{
    /** A tiny data-URI stand-in for a public image, or null when one cannot be made. */
    public static function dataUri(string $src): ?string
    {
        $file = self::publicFile($src);

        if ($file === null) {
            return null;
        }

        $key = 'blur-preview:'.md5($file.'|'.filemtime($file));

        try {
            return Cache::remember($key, now()->addDays(30), fn () => self::encode($file));
        } catch (Throwable) {
            return self::encode($file);
        }
    }

    private static function publicFile(string $src): ?string
    {
        $path = parse_url($src, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return null;
        }

        $candidate = public_path(rawurldecode(ltrim($path, '/')));
        $file = realpath($candidate);
        $root = realpath(public_path());

        if ($file === false || $root === false || ! is_file($file)) {
            return null;
        }

        $file = str_replace('\\', '/', $file);
        $root = rtrim(str_replace('\\', '/', $root), '/').'/';

        if (! str_starts_with(strtolower($file), strtolower($root))) {
            return null;
        }

        return $file;
    }

    private static function encode(string $file): ?string
    {
        $info = @getimagesize($file);

        if ($info === false) {
            return null;
        }

        [$width, $height, $type] = $info;

        if ($width < 1 || $height < 1) {
            return null;
        }

        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file),
            IMAGETYPE_PNG => @imagecreatefrompng($file),
            IMAGETYPE_GIF => @imagecreatefromgif($file),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false,
            default => false,
        };

        if ($source === false) {
            return null;
        }

        $targetWidth = 20;
        $targetHeight = max(1, (int) round($height * ($targetWidth / $width)));
        $thumb = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($thumb === false) {
            imagedestroy($source);

            return null;
        }

        $white = imagecolorallocate($thumb, 255, 255, 255);
        imagefill($thumb, 0, 0, $white);
        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        imagedestroy($source);

        ob_start();
        imagejpeg($thumb, null, 40);
        $bytes = ob_get_clean();
        imagedestroy($thumb);

        if ($bytes === false || $bytes === '') {
            return null;
        }

        return 'data:image/jpeg;base64,'.base64_encode($bytes);
    }
}
