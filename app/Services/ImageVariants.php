<?php

namespace App\Services;

use App\Models\Contact;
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

    public static function srcset(Contact $contact): ?string
    {
        if (!$contact->photo || !str_ends_with($contact->photo, '.webp')) {
            return null;
        }

        $storage = self::storage();
        $identifier = self::identifier($contact->photo);
        $variants = [];

        foreach (self::WIDTHS as $width) {
            $path = "contact-photos/$identifier-$width.webp";

            if (!$storage->exists($path)) {
                continue;
            }

            $variants[$width] = route(
                'contacts.photo',
                [
                    'contact' => $contact,
                    'width' => $width
                ]
            ) . " {$width}w";
        }

        if (empty($variants)) {
            return null;
        }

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
