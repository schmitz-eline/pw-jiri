<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceDownloadController extends Controller
{
    public function __invoke(Resource $resource): StreamedResponse
    {
        Gate::authorize('download', $resource);

        abort_unless(
            $resource->type == 'file' && !empty($resource->url),
            404
        );

        $disk = Storage::disk(config('filesystems.uploads_disk'));

        abort_unless($disk->exists($resource->url), 404);

        return $disk->download($resource->url, basename($resource->url));
    }
}
