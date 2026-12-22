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

        $identifier = preg_replace('/-\d+$/', '', pathinfo($path, PATHINFO_FILENAME));

        $variant_path = "contact-photos/$identifier-$width.webp";

        $disk = Storage::disk(config('filesystems.uploads_disk'));

        abort_unless($disk->exists($variant_path), 404);

        return $disk->response(
            $variant_path,
            null,
            [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'private, no-store'
            ]
        );
    }
}
