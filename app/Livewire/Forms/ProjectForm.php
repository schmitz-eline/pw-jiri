<?php

namespace App\Livewire\Forms;

use App\Models\Project;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProjectForm extends Form
{
    public ?Project $project = null;

    #[Validate('required|min:5|max:255')]
    public string $project_name = '';

    #[Validate('nullable')]
    public string $project_desc = '';

    public array $resources = [];

    public function rules(): array
    {
        return [
            'resources' => ['array'],
            'resources.*.name' => ['required', 'string', 'min:3', 'max:255'],
            'resources.*.url' => ['required', 'url', 'max:2048'],
        ];
    }

    public function setProject(Project $project): void
    {
        $this->project = $project;

        $this->project_name = $project->name;
        $this->project_desc = $project->desc ?? '';

        $this->resources = $project->resources
            ->map(fn($resource) => [
                'name' => $resource->name,
                'url' => $resource->url
            ])
            ->toArray();
    }

    public function store(): Project
    {
        $this->validate();

        $project = auth()->user()->projects()->create([
            'name' => $this->project_name,
            'desc' => $this->project_desc
        ]);

        foreach ($this->resources as $resource) {
            $project->resources()->create([
                'name' => $resource['name'],
                'url' => $resource['url']
            ]);
        }

        return $project;
    }

    public function update(): void
    {
        $this->validate();

        $this->project->update([
            'name' => $this->project_name,
            'desc' => $this->project_desc
        ]);

        $this->project->resources()->delete();

        foreach ($this->resources as $resource) {
            $this->project->resources()->create([
                'name' => $resource['name'],
                'url' => $resource['url']
            ]);
        }
    }

    public function delete(): void
    {
        $this->project->resources()->delete();
        $this->project->delete();
    }
}
