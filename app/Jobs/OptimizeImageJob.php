<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class OptimizeImageJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Model  $model,
        public string $column,
        public string $path,
        public string $target_dir,
        public int    $max_width = 720,
        public string $disk = 'public',
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $storage = Storage::disk($this->disk);

        if (!$storage->exists($this->path)) {
            return;
        }

        $fresh_model = $this->model->fresh();
        if (!$fresh_model || $fresh_model->{$this->column} !== $this->path) {
            $storage->delete($this->path);
            return;
        }

        $encoded = Image::decode($storage->get($this->path))
            ->scaleDown(width: $this->max_width)
            ->encodeUsingFormat(Format::WEBP, quality: 80);

        $optimized_path = $this->target_dir . '/' . pathinfo($this->path, PATHINFO_FILENAME) . '.webp';

        $storage->put($optimized_path, (string)$encoded);

        $fresh_model->updateQuietly([
            $this->column => $optimized_path
        ]);

        if ($optimized_path !== $this->path) {
            $storage->delete($this->path);
        }
    }
}
