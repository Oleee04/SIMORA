<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class FileSecurityService
{
    /**
     * Validasi mendalam untuk unggahan file gambar (foto motor, avatar, bukti transfer).
     */
    public static function validateImage(UploadedFile $file, int $maxKb = 2048, string $fieldName = 'foto'): void
    {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([$fieldName => 'File gambar gagal diunggah atau rusak.']);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw ValidationException::withMessages([$fieldName => 'Format foto harus JPG, JPEG, PNG, atau WEBP.']);
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([$fieldName => "Ukuran foto maksimal {$maxKb} KB."]);
        }

        $realPath = $file->getRealPath();
        $imgInfo = $realPath ? @getimagesize($realPath) : false;
        if ($imgInfo === false) {
            throw ValidationException::withMessages([$fieldName => 'File yang diunggah bukan gambar yang valid.']);
        }
    }

    /**
     * Validasi mendalam untuk unggahan model 3D (.glb / .gltf) termasuk pemeriksaan header binary/JSON.
     */
    public static function validate3dModel(UploadedFile $file, int $maxMb = 15, string $fieldName = 'model_3d'): void
    {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([$fieldName => 'File model 3D gagal diunggah atau rusak.']);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['glb', 'gltf'], true)) {
            throw ValidationException::withMessages([$fieldName => 'Format model 3D hanya mendukung .glb atau .gltf.']);
        }

        if ($file->getSize() > $maxMb * 1024 * 1024) {
            throw ValidationException::withMessages([$fieldName => "Ukuran file model 3D maksimal {$maxMb} MB."]);
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            throw ValidationException::withMessages([$fieldName => 'File model 3D tidak dapat dibaca.']);
        }

        if ($ext === 'glb') {
            $handle = fopen($realPath, 'rb');
            $header = $handle ? fread($handle, 4) : '';
            if ($handle) {
                fclose($handle);
            }
            // Magic bytes standar GLB adalah ASCII "glTF" (0x67 0x6C 0x54 0x46)
            if ($header !== 'glTF') {
                throw ValidationException::withMessages([$fieldName => 'File .glb tidak valid (header glTF tidak ditemukan).']);
            }
        } elseif ($ext === 'gltf') {
            $raw = file_get_contents($realPath);
            $decoded = json_decode((string) $raw, true);
            if (!is_array($decoded) || !isset($decoded['asset'])) {
                throw ValidationException::withMessages([$fieldName => 'File .gltf tidak valid (struktur JSON glTF tidak sesuai).']);
            }
        }
    }

    /**
     * Validasi dokumen surat privat (STNK/BPKB/Faktur): PDF atau gambar.
     */
    public static function validatePrivateDocument(UploadedFile $file, int $maxKb = 4096, string $fieldName = 'dokumen_surat'): void
    {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([$fieldName => 'File dokumen surat gagal diunggah.']);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            throw ValidationException::withMessages([$fieldName => 'Dokumen surat harus berformat PDF, JPG, JPEG, atau PNG.']);
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([$fieldName => "Ukuran dokumen surat maksimal {$maxKb} KB."]);
        }

        $realPath = $file->getRealPath();
        if ($ext === 'pdf') {
            $handle = fopen($realPath, 'rb');
            $header = $handle ? fread($handle, 4) : '';
            if ($handle) {
                fclose($handle);
            }
            if ($header !== '%PDF') {
                throw ValidationException::withMessages([$fieldName => 'File PDF tidak valid.']);
            }
        } else {
            if (@getimagesize($realPath) === false) {
                throw ValidationException::withMessages([$fieldName => 'File gambar dokumen tidak valid.']);
            }
        }
    }
}
