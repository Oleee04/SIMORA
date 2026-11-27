<?php

namespace App\Helpers;

class ImageHelper
{
    public static function uploadAndResize($file, $directory, $fileName, $width = null, $height = null)
    {
        $destinationPath = rtrim(public_path($directory), '/\\');

        // Pastikan direktori tujuan sudah ada
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $image = null;

        // Tentukan metode pembuatan gambar berdasarkan ekstensi file
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = imagecreatefromjpeg($file->getRealPath());
                break;
            case 'png':
                $image = imagecreatefrompng($file->getRealPath());
                break;
            case 'gif':
                $image = imagecreatefromgif($file->getRealPath());
                break;
            default:
                throw new \Exception('Unsupported image type: ' . $extension);
        }

        if (!$image) {
            throw new \Exception('Failed to process image file');
        }

        // Resize gambar jika lebar diset
        if ($width) {
            $oldWidth = imagesx($image);
            $oldHeight = imagesy($image);
            $aspectRatio = $oldWidth / $oldHeight;

            if (!$height) {
                $height = (int) round($width / $aspectRatio); // Hitung tinggi dengan mempertahankan aspek rasio
            }

            $newImage = imagecreatetruecolor((int) $width, (int) $height);

            // Pertahankan transparansi untuk format PNG dan GIF
            if ($extension === 'png') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, (int) $width, (int) $height, $transparent);
            } elseif ($extension === 'gif') {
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

        $filePath = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        // Simpan gambar sesuai tipe ekstensi
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($image, $filePath, 90);
                break;
            case 'png':
                imagepng($image, $filePath, 8);
                break;
            case 'gif':
                imagegif($image, $filePath);
                break;
        }

        imagedestroy($image);
        return $fileName;
    }
}
