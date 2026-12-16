<?php

namespace App\Livewire\Concerns;

use App\Contracts\HasResources;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait InteractsWithResources
{
    public array $resources = [];

    public function updatedFormResources(mixed $value, string $key): void
    {
        if (str_ends_with($key, '.type')) {
            $index = explode('.', $key)[0];
            $this->resources[$index]['url'] = '';
            $this->resources[$index]['file'] = null;
        }
    }

    public function addResource(): void
    {
        $this->resources[] = [
            'id' => Str::uuid()->toString(),
            'name' => '',
            'type' => 'link',
            'url' => '',
            'file' => null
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
            'resources.*.name' => ['required', 'string', 'min:3', 'max:255'],
            'resources.*.type' => ['required', Rule::in(['link', 'file'])]
        ];

        foreach ($this->resources as $index => $resource) {
            if (($resource['type'] ?? 'link') === 'file') {
                $rules["resources.$index.url"] = ['nullable'];
                $rules["resources.$index.file"] = [
                    empty($resource['url']) ? 'required' : 'nullable',
                    'file',
                    'max:10240'
                ];
            } else {
                $rules["resources.$index.url"] = ['required', 'url', 'max:2048'];
                $rules["resources.$index.file"] = ['nullable'];
            }
        }

        return $rules;
    }

    protected function fillResourcesFrom(HasResources $model): void
    {
        $this->resources = $model->resources
            ->map(fn($resource) => [
                'id' => $resource->id,
                'name' => $resource->name,
                'type' => $resource->type,
                'url' => $resource->url,
                'file' => null
            ])
            ->toArray();
    }

    protected function syncResources(HasResources $model): void
    {
        $kept_ids = collect($this->resources)->pluck('id');

        $model->resources()->whereNotIn('id', $kept_ids)
            ->each(function ($old_resource) {
                if ($old_resource['type'] === 'file') {
                    Storage::disk('public')->delete($old_resource->url);
                }
                $old_resource->delete();
            });

        foreach ($this->resources as $resource) {
            $final_url = $resource['url'];

            if ($resource['type'] === 'file' && ($resource['file'] ?? null) instanceof TemporaryUploadedFile) {
                if (!empty($resource['url'])) {
                    Storage::disk('public')->delete($resource['url']);
                }
                $filename = time() . '_' . $resource['file']->getClientOriginalName();
                $final_url = $resource['file']->storeAs('resources', $filename, 'public');
            }

            $model->resources()->updateOrCreate(
                ['id' => $resource['id']],
                [
                    'name' => $resource['name'],
                    'type' => $resource['type'],
                    'url' => $final_url
                ]
            );
        }
    }

    protected function deleteResources(HasResources $model): void
    {
        $model->resources->each(function ($resource) {
            if ($resource['type'] === 'file') {
                Storage::disk('public')->delete($resource->url);
            }
        });

        $model->resources()->delete();
    }
}
