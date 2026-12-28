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

    private function saveLink(
        Implementation $implementation,
        Requirement    $requirement,
        ?Resource      $existing,
        array          $data
    ): bool
    {
        $url = trim($data['url'] ?? '');

        if ($url === '') {
            if (!$existing) {
                return false;
            }
            $this->collectOldFile($existing);
            $existing->delete();
            return true;
        }

        $changed = !$existing
            || $existing->type !== 'link'
            || $existing->url !== $url;

        if (!$changed) {
            return false;
        }

        $values = $this->resourceData($requirement, 'link', $url);

        $this->collectOldFile($existing);
        $this->saveResource($implementation, $existing, $values);

        return true;
    }

    private function saveFile(
        Implementation $implementation,
        Requirement    $requirement,
        ?Resource      $existing,
        array          $data
    ): bool
    {
        $file = $data['file'] ?? null;
        $remove_file = $data['remove_file'] ?? false;

        if ($remove_file) {
            if (!$existing) {
                return false;
            }
            $this->collectOldFile($existing);
            $existing->delete();
            return true;
        }

        if (!$file instanceof TemporaryUploadedFile) {
            return false;
        }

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

        return true;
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
        $disk = Storage::disk(config('filesystems.uploads_disk'));

        foreach ($this->old_paths as $path) {
            if (Resource::query()->where('url', $path)->exists()) {
                continue;
            }
            $disk->delete($path);
        }

        $this->uploaded_paths = [];
        $this->old_paths = [];
    }

    public function save(
        Implementation $implementation,
        Requirement    $requirement,
        array          $data
    ): bool
    {
        $is_missing = $data['is_missing'] ?? false;

        $submission = $implementation->submissions()
            ->firstOrNew([
                'requirement_id' => $requirement->id
            ]);

        $submission_changed = !$submission->exists || (bool)$submission->is_missing !== (bool)$is_missing;

        if ($submission_changed) {
            $submission->is_missing = $is_missing;
            $submission->save();
        }

        if ($is_missing) {
            return $submission_changed;
        }

        $existing = $implementation->resources()
            ->where('requirement_id', $requirement->id)
            ->first();

        $resource_changed = match ($requirement->type) {
            'link' => $this->saveLink(
                $implementation,
                $requirement,
                $existing,
                $data
            ),
            'file' => $this->saveFile(
                $implementation,
                $requirement,
                $existing,
                $data
            ),
            default => false
        };

        return $submission_changed || $resource_changed;
    }
}
