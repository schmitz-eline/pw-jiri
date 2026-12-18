<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Services\ImageVariants;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;
use Throwable;

class OptimizeImageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $contactId,
        public string $path
    )
    {
    }

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $storage = Storage::disk(
            config('filesystems.uploads_disk')
        );

        $contact = Contact::find($this->contactId);

        if (
            !$contact ||
            $contact->photo !== $this->path ||
            !$storage->exists($this->path)
        ) {
            return;
        }

        $image = Image::decode(
            $storage->get($this->path)
        );

        $originalWidth = $image->width();

        $widths = collect(ImageVariants::WIDTHS)
            ->filter(fn($width) => $width <= $originalWidth)
            ->values()
            ->all();

        if (empty($widths)) {
            $widths = [$originalWidth];
        }

        $filename = pathinfo(
            $this->path,
            PATHINFO_FILENAME
        );

        $generated = [];

        try {
            foreach ($widths as $width) {
                $optimizedPath = "contact-photos/$filename-$width.webp";

                $optimized = Image::decode($storage->get($this->path))
                    ->scaleDown(width: $width)
                    ->encodeUsingFormat(Format::WEBP, quality: 80);

                if (!$storage->put($optimizedPath, (string)$optimized)) {
                    throw new RuntimeException(
                        "Impossible d'enregistrer $optimizedPath"
                    );
                }

                $generated[] = $optimizedPath;
            }

            $finalPath = end($generated);

            $updated = Contact::query()
                ->whereKey($this->contactId)
                ->where('photo', $this->path)
                ->update(['photo' => $finalPath]);

            if (!$updated) {
                $storage->delete($generated);
                return;
            }

            $storage->delete($this->path);

        } catch (Throwable $exception) {
            $storage->delete($generated);

            throw $exception;
        }
    }
}
