<?php

namespace App\Support;

use GdImage;

class ImageOrientation
{
    /**
     * Đọc thẻ EXIF Orientation từ file ảnh (nếu có).
     */
    public static function readExifOrientation(string $filePath): ?int
    {
        if (! is_file($filePath) || ! function_exists('exif_read_data')) {
            return null;
        }

        $exif = @exif_read_data($filePath);
        if (! is_array($exif) || ! isset($exif['Orientation'])) {
            return null;
        }

        $orientation = (int) $exif['Orientation'];

        return ($orientation >= 1 && $orientation <= 8) ? $orientation : null;
    }

    /**
     * Xoay và/hoặc lật ảnh tại chỗ cho đúng chiều thẳng đứng theo mã EXIF Orientation (2-8).
     * Trả về true nếu ảnh đã được chỉnh hướng và ghi đè thành công.
     */
    public static function applyOrientationFromFile(string $filePath, ?int $forcedOrientation = null, int $quality = 90): bool
    {
        if (! is_file($filePath) || ! extension_loaded('gd')) {
            return false;
        }

        $orientation = $forcedOrientation ?? self::readExifOrientation($filePath);
        if ($orientation === null || $orientation === 1) {
            return false;
        }

        $imageInfo = @getimagesize($filePath);
        if (! is_array($imageInfo) || empty($imageInfo['mime'])) {
            return false;
        }

        $mime = $imageInfo['mime'];
        $image = self::createImageResource($filePath, $mime);
        if (! $image instanceof GdImage) {
            return false;
        }

        $transformed = self::transformByOrientation($image, $orientation);
        if (! $transformed instanceof GdImage) {
            imagedestroy($image);

            return false;
        }

        $saved = self::saveImageResource($transformed, $filePath, $mime, $quality);

        imagedestroy($transformed);
        if ($transformed !== $image) {
            imagedestroy($image);
        }

        return $saved;
    }

    /**
     * Biến đổi GdImage theo mã EXIF Orientation chuẩn (1-8).
     */
    private static function transformByOrientation(GdImage $image, int $orientation): GdImage|false
    {
        switch ($orientation) {
            case 2:
                imageflip($image, IMG_FLIP_HORIZONTAL);

                return $image;
            case 3:
                return imagerotate($image, 180, 0);
            case 4:
                imageflip($image, IMG_FLIP_VERTICAL);

                return $image;
            case 5:
                $rotated = imagerotate($image, -90, 0);
                if ($rotated instanceof GdImage) {
                    imageflip($rotated, IMG_FLIP_HORIZONTAL);
                }

                return $rotated;
            case 6:
                return imagerotate($image, -90, 0);
            case 7:
                $rotated = imagerotate($image, 90, 0);
                if ($rotated instanceof GdImage) {
                    imageflip($rotated, IMG_FLIP_HORIZONTAL);
                }

                return $rotated;
            case 8:
                return imagerotate($image, 90, 0);
            default:
                return $image;
        }
    }

    private static function createImageResource(string $filePath, string $mime): GdImage|false
    {
        return match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($filePath),
            'image/png' => @imagecreatefrompng($filePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : false,
            default => false,
        };
    }

    private static function saveImageResource(GdImage $image, string $filePath, string $mime, int $quality): bool
    {
        return match ($mime) {
            'image/jpeg', 'image/jpg' => @imagejpeg($image, $filePath, $quality),
            'image/png' => self::savePngPreservingAlpha($image, $filePath),
            'image/webp' => function_exists('imagewebp') ? @imagewebp($image, $filePath, $quality) : false,
            default => false,
        };
    }

    private static function savePngPreservingAlpha(GdImage $image, string $filePath): bool
    {
        imagealphablending($image, false);
        imagesavealpha($image, true);

        return @imagepng($image, $filePath, 6);
    }
}
