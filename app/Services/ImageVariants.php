<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

class ImageVariants
{
    public const array WIDTHS = [240, 480, 720];

    private static function storage(): Filesystem
    {
        return Storage::disk(config('filesystems.uploads_disk'));
    }

    private static function identifier(string $path): string
    {
        $filename = pathinfo($path, PATHINFO_FILENAME);
        return preg_replace('/-\d+$/', '', $filename);
    }

    public static function srcset(?string $path): ?string
    {
        if (!$path || !str_ends_with($path, '.webp')) {
            return null;
        }

        $storage = self::storage();
        $identifier = self::identifier($path);
        $variants = [];

        foreach ($storage->files('contact-photos') as $file) {
            if (!preg_match(
                '/^' . preg_quote($identifier, '/') . '-(\d+)\.webp$/',
                basename($file),
                $matches
            )) {
                continue;
            }
            $width = (int)$matches[1];
            $variants[$width] = $storage->url($file) . " {$width}w";
        }

        if (empty($variants)) {
            return null;
        }

        ksort($variants);
        return implode(', ', $variants);
    }

    public static function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        $storage = self::storage();
        $identifier = self::identifier($path);

        foreach ($storage->files('contact-photos') as $file) {
            if (preg_match(
                '/^' . preg_quote($identifier, '/') . '-\d+\.webp$/',
                basename($file)
            )) {
                $storage->delete($file);
            }
        }

        $storage->delete($path);
    }
}
