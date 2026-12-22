<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\ImageVariants;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactPhotoController extends Controller
{
    public function __invoke(Contact $contact, int $width = 240): StreamedResponse
    {
        Gate::authorize('view', $contact);

        abort_unless(
            in_array($width, ImageVariants::WIDTHS, true),
            404
        );

        abort_unless(!empty($contact->photo), 404);

        $path = $contact->photo;

        $disk = Storage::disk(config('filesystems.uploads_disk'));

        if (str_ends_with($path, '.webp')) {
            $identifier = preg_replace('/-\d+$/', '', pathinfo($path, PATHINFO_FILENAME));
            $variant_path = "contact-photos/$identifier-$width.webp";
            if ($disk->exists($variant_path)) {
                $path = $variant_path;
            }
        }

        abort_unless($disk->exists($path), 404);

        return $disk->response(
            $path,
            null,
            [
                'Content-Type' => $disk->mimeType($path),
                'Cache-Control' => 'private, no-store'
            ]
        );
    }
}
