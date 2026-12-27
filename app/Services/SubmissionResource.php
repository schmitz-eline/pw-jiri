<?php

namespace App\Services;

use App\Models\Implementation;
use App\Models\Requirement;
use App\Models\Resource;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class SubmissionResource
{
    private array $uploaded_paths = [];
    private array $old_paths = [];

    public function save(
        Implementation $implementation,
        Requirement    $requirement,
        array          $data
    ): void
    {
        $is_missing = $data['is_missing'] ?? false;

        $implementation->submissions()->updateOrCreate(
            ['requirement_id' => $requirement->id],
            ['is_missing' => $is_missing]
        );

        if ($is_missing) {
            return;
        }

        $existing = $implementation->resources()
            ->where('requirement_id', $requirement->id)
            ->first();

        if ($requirement->type === 'link') {
            $this->saveLink($implementation, $requirement, $existing, $data);
        }

        if ($requirement->type === 'file') {
            $this->saveFile($implementation, $requirement, $existing, $data);
        }
    }

    private function saveLink(
        Implementation $implementation,
        Requirement    $requirement,
        ?Resource      $existing,
        array          $data
    ): void
    {
        $url = trim($data['url'] ?? '');

        if ($url === '') {
            $this->collectOldFile($existing);
            $existing?->delete();
            return;
        }

        $values = $this->resourceData($requirement, 'link', $url);

        $this->collectOldFile($existing);
        $this->saveResource($implementation, $existing, $values);
    }

    private function saveFile(
        Implementation $implementation,
        Requirement    $requirement,
        ?Resource      $existing,
        array          $data
    ): void
    {
        $file = $data['file'] ?? null;
        $remove_file = $data['remove_file'] ?? false;

        if ($remove_file) {
            if ($existing) {
                $this->collectOldFile($existing);
                $existing->delete();
            }

            return;
        }

        if ($file instanceof TemporaryUploadedFile) {
            $path = $file->store(
                'resources',
                config('filesystems.uploads_disk')
            );

            if (!$path) {
                throw new RuntimeException(__('common.resources.unable_save'));
            }

            $this->uploaded_paths[] = $path;

            $values = $this->resourceData($requirement, 'file', $path);

            $this->collectOldFile($existing);
            $this->saveResource($implementation, $existing, $values);
        }
    }

    private function resourceData(
        Requirement $requirement,
        string      $type,
        string      $url
    ): array
    {
        return [
            'name' => $requirement->name,
            'type' => $type,
            'url' => $url,
            'requirement_id' => $requirement->id
        ];
    }

    private function saveResource(
        Implementation $implementation,
        ?Resource      $existing,
        array          $values
    ): void
    {
        if ($existing) {
            $existing->update($values);
        } else {
            $implementation->resources()->create($values);
        }
    }

    private function collectOldFile(?Resource $resource): void
    {
        if (
            $resource?->type === 'file'
            && $resource->url
            && !in_array($resource->url, $this->old_paths, true)
        ) {
            $this->old_paths[] = $resource->url;
        }
    }

    public function rollbackFiles(): void
    {
        if ($this->uploaded_paths) {
            Storage::disk(config('filesystems.uploads_disk'))
                ->delete($this->uploaded_paths);
        }

        $this->uploaded_paths = [];
        $this->old_paths = [];
    }

    public function cleanupOldFiles(): void
    {
        if ($this->old_paths) {
            Storage::disk(config('filesystems.uploads_disk'))
                ->delete($this->old_paths);
        }

        $this->uploaded_paths = [];
        $this->old_paths = [];
    }
}
