<?php

namespace App\Jobs;

use App\Services\ImageVariants;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteStoredFileJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $path
    ) {}

    public function handle(): void
    {
        ImageVariants::delete($this->path);
    }
}
