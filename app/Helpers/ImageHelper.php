<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    public static function uploadAndResize($file, $directory, $fileName, $width = null, $height = null)
    {
        $relativeDirectory = str_replace('\\', '/', trim($directory, '/\\'));
        if (strpos($relativeDirectory, 'storage/') === 0) {
            $relativeDirectory = substr($relativeDirectory, strlen('storage/'));
        }

        if ($relativeDirectory === '' || in_array('..', explode('/', $relativeDirectory), true)) {
            throw new \InvalidArgumentException('Invalid image storage directory.');
        }

        $publicDisk = Storage::disk('public');
        $publicDisk->makeDirectory($relativeDirectory);
        $destinationPath = rtrim($publicDisk->path($relativeDirectory), '/\\');

        if (!is_dir($destinationPath)) {
            throw new \RuntimeException('Failed to create image storage directory.');
        }

        $realPath = $file->getRealPath() ?: $file->getPathname();
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $filePath = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        $imgInfo = $realPath ? @getimagesize($realPath) : false;
        $detectedType = is_array($imgInfo) ? ($imgInfo[2] ?? null) : null;

        $image = self::createGdImage($realPath, $detectedType, $extension);

        // Jika GD tidak dapat mendekode format tertentu (mis. WebP tanpa libwebp atau JPEG non-standar),
        // salin langsung file gambar yang sudah lolos validasi FileSecurityService agar proses simpan tidak 500.
        if (!$image) {
            if ($realPath && @copy($realPath, $filePath) && is_file($filePath) && filesize($filePath) > 0) {
                return $fileName;
            }
            throw new \Exception('Failed to process image file');
        }

        // Resize gambar jika lebar diset
        if ($width) {
            $oldWidth = imagesx($image);
            $oldHeight = imagesy($image);

            if ($oldWidth > 0 && $oldHeight > 0) {
                $aspectRatio = $oldWidth / $oldHeight;

                if (!$height) {
                    $height = max(1, (int) round($width / $aspectRatio));
                }

                $newImage = imagecreatetruecolor((int) $width, (int) $height);

                if (in_array($extension, ['png', 'webp'], true) || in_array($detectedType, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                    imagealphablending($newImage, false);
                    imagesavealpha($newImage, true);
                    $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                    imagefilledrectangle($newImage, 0, 0, (int) $width, (int) $height, $transparent);
                } elseif ($extension === 'gif' || $detectedType === IMAGETYPE_GIF) {
                    $transparentIndex = imagecolortransparent($image);
                    if ($transparentIndex >= 0) {
                        $transparentColor = imagecolorsforindex($image, $transparentIndex);
                        $newTransparent = imagecolorallocate($newImage, $transparentColor['red'], $transparentColor['green'], $transparentColor['blue']);
                        imagefill($newImage, 0, 0, $newTransparent);
                        imagecolortransparent($newImage, $newTransparent);
                    }
                }

                imagecopyresampled($newImage, $image, 0, 0, 0, 0, (int) $width, (int) $height, $oldWidth, $oldHeight);
                imagedestroy($image);
                $image = $newImage;
            }
        }

        // Simpan gambar sesuai ekstensi target (fallback aman ke JPEG/salin file bila encoder tidak tersedia)
        $saved = false;
        switch ($extension) {
            case 'png':
                $saved = @imagepng($image, $filePath, 8);
                break;
            case 'gif':
                $saved = @imagegif($image, $filePath);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    $saved = @imagewebp($image, $filePath, 90);
                }
                break;
            case 'jpeg':
            case 'jpg':
            default:
                $saved = @imagejpeg($image, $filePath, 90);
                break;
        }

        imagedestroy($image);

        if (!$saved && (!$realPath || !@copy($realPath, $filePath))) {
            throw new \RuntimeException('Failed to save image file.');
        }

        if (!is_file($filePath) || filesize($filePath) === 0) {
            throw new \RuntimeException('Image file was not saved correctly.');
        }

        return $fileName;
    }

    private static function createGdImage(?string $realPath, ?int $detectedType, string $extension)
    {
        if (!$realPath || !is_readable($realPath)) {
            return null;
        }

        $image = null;

        switch ($detectedType) {
            case IMAGETYPE_JPEG:
                $image = @imagecreatefromjpeg($realPath);
                break;
            case IMAGETYPE_PNG:
                $image = @imagecreatefrompng($realPath);
                break;
            case IMAGETYPE_GIF:
                $image = @imagecreatefromgif($realPath);
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    $image = @imagecreatefromwebp($realPath);
                }
                break;
        }

        if ($image) {
            return $image;
        }

        // Fallback berdasarkan ekstensi jika getimagesize tidak memberi tipe spesifik
        if (!$detectedType) {
            switch ($extension) {
                case 'jpeg':
                case 'jpg':
                    $image = @imagecreatefromjpeg($realPath);
                    break;
                case 'png':
                    $image = @imagecreatefrompng($realPath);
                    break;
                case 'gif':
                    $image = @imagecreatefromgif($realPath);
                    break;
                case 'webp':
                    if (function_exists('imagecreatefromwebp')) {
                        $image = @imagecreatefromwebp($realPath);
                    }
                    break;
            }
            if ($image) {
                return $image;
            }
        }

        // Fallback terakhir: baca dari raw binary string
        $raw = @file_get_contents($realPath);
        if ($raw !== false && $raw !== '') {
            $fromString = @imagecreatefromstring($raw);
            if ($fromString !== false) {
                return $fromString;
            }
        }

        return null;
    }
}
