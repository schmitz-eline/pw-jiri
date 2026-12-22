<?php

namespace App\Livewire\Concerns;

use App\Contracts\HasResources;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;
use App\Models\Resource;

trait InteractsWithResources
{
    public array $resources = [];

    private const array ALLOWED_RESOURCE_TYPES = [
        'pdf',
        'doc', 'docx',
        'xls', 'xlsx',
        'ppt', 'pptx',
        'zip'
    ];

    public function addResource(): void
    {
        $this->resources[] = [
            'id' => null,
            'key' => Str::uuid()->toString(),
            'name' => '',
            'type' => 'link',
            'url' => '',
            'file' => null,
            'saved_type' => null,
            'remove_file' => false
        ];
    }

    public function removeResource(int $index): void
    {
        unset($this->resources[$index]);
        $this->resources = array_values($this->resources);
    }

    protected function resourceRules(): array
    {
        $rules = [
            'resources' => ['array'],
            'resources.*.id' => ['nullable', 'uuid'],
            'resources.*.key' => ['required', 'uuid'],
            'resources.*.name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'distinct:ignore_case',
            ],
            'resources.*.type' => [
                'required',
                Rule::in(['link', 'file']),
            ],
        ];

        foreach ($this->resources as $index => $resource) {
            if (($resource['type'] ?? 'link') === 'link') {
                $rules["resources.$index.url"] = [
                    'required',
                    'url',
                    'max:2048',
                ];
                continue;
            }

            $id = $resource['id'] ?? null;

            $existing = $id && $this->project
                ? $this->project->resources()
                    ->whereKey($id)
                    ->first()
                : null;

            $hasExistingFile = $existing
                && $existing->type === 'file'
                && !empty($existing->url)
                && !($resource['remove_file'] ?? false);

            $rules["resources.$index.file"] = [
                $hasExistingFile ? 'nullable' : 'required',
                'file',
                'mimes:' . implode(',', self::ALLOWED_RESOURCE_TYPES),
                'extensions:' . implode(',', self::ALLOWED_RESOURCE_TYPES),
                'max:10240',
            ];
        }
        return $rules;
    }

    protected function validateResourceNames(): void
    {
        $names = [];

        foreach ($this->resources as $index => $resource) {
            $name = mb_strtolower(trim($resource['name']));

            if (in_array($name, $names, true)) {
                throw ValidationException::withMessages([
                    "form.resources.$index.name" =>
                        __('common.resources.already_used'),
                ]);
            }

            $names[] = $name;
        }
    }

    protected function fillResourcesFrom(HasResources $model): void
    {
        $this->resources = $model->resources
            ->map(fn($resource) => [
                'id' => $resource->id,
                'key' => $resource->id,
                'name' => $resource->name,
                'type' => $resource->type,
                'url' => $resource->url,
                'file' => null,
                'saved_type' => $resource->type,
                'remove_file' => false
            ])
            ->toArray();
    }

    protected function syncResources(
        HasResources $model,
        array        &$uploadedPaths,
        array        &$old_paths
    ): void
    {
        $keptIds = collect($this->resources)
            ->pluck('id')
            ->filter()
            ->all();

        /** @var Resource $resource */
        foreach (
            $model->resources()
                ->whereNotIn('id', $keptIds)
                ->get() as $resource
        ) {
            if ($resource->type === 'file') {
                $old_paths[] = $resource->url;
            }

            $resource->delete();
        }

        /** @var Resource|null $existing */
        foreach ($this->resources as $resource) {
            $id = $resource['id'] ?? null;

            $existing = $id
                ? $model->resources()->whereKey($id)->first()
                : null;

            if ($id && !$existing) {
                throw ValidationException::withMessages([
                    'form.resources' =>
                        __('common.resources.invalid_id'),
                ]);
            }

            $type = $resource['type'];
            $file = $resource['file'] ?? null;

            $old_path = $existing?->type === 'file'
                ? $existing->url
                : null;

            if ($type === 'link') {
                $url = $resource['url'];
            } elseif ($file instanceof TemporaryUploadedFile) {
                $url = $file->store(
                    'resources',
                    config('filesystems.uploads_disk')
                );

                if (!$url) {
                    throw new RuntimeException(
                        __('common.resources.unable_save')
                    );
                }

                $uploadedPaths[] = $url;
            } else {
                $url = ($resource['remove_file'] ?? false)
                    ? null
                    : $old_path;
            }

            $data = [
                'name' => trim($resource['name']),
                'type' => $type,
                'url' => $url,
            ];

            if ($existing) {
                $existing->update($data);
            } else {
                $model->resources()->create($data);
            }

            if ($old_path && $old_path !== $url) {
                $old_paths[] = $old_path;
            }
        }
    }

    public function removeResourceFile(int $index): void
    {
        if (!isset($this->resources[$index])) {
            return;
        }

        $this->resources[$index]['file'] = null;
        $this->resources[$index]['remove_file'] = true;
    }

    protected function deleteResources(
        HasResources $model,
        array        &$old_paths
    ): void
    {
        foreach ($model->resources as $resource) {
            if ($resource->type === 'file') {
                $old_paths[] = $resource->url;
            }

            $resource->delete();
        }
    }

    protected function deleteFiles(array $paths): void
    {
        $paths = array_values(array_unique(
            array_filter($paths)
        ));

        if ($paths) {
            Storage::disk(
                config('filesystems.uploads_disk')
            )->delete($paths);
        }
    }
}
