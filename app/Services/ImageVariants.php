<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageVariants
{
    public const array WIDTHS = [240, 480, 720];

    private static function basePath(string $path): ?string
    {
        if (!preg_match('/-\d+\.webp$/', $path)) {
            return null;
        }

        return preg_replace('/-\d+\.webp$/', '', $path);
    }

    public static function srcset(?string $path): ?string
    {
        if (!$path || str_contains($path, '/raw/')) {
            return null;
        }

        $base = self::basePath($path);

        if (!$base) {
            return null;
        }

        $storage = Storage::disk('public');
        $variants = [];

        foreach (self::WIDTHS as $width) {
            $variant = "{$base}-{$width}.webp";

            if ($storage->exists($variant)) {
                $variants[] = $storage->url($variant) . " {$width}w}";
            }
        }

        return $variants ? implode(', ', $variants) : null;
    }

    public static function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        $storage = Storage::disk('public');
        $storage->delete($path);

        $base = self::basePath($path);
        if (!$base) {
            return;
        }

        foreach (self::WIDTHS as $width) {
            $storage->delete("{$base}/{$width}w");
        }
    }
}
