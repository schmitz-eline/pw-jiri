<?php

namespace App\Livewire\Forms;

use App\Livewire\Concerns\InteractsWithResources;
use App\Models\Project;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProjectForm extends Form
{
    use InteractsWithResources;

    public ?Project $project = null;

    #[Validate('required|min:5|max:255')]
    public string $project_name = '';

    #[Validate('nullable')]
    public string $project_desc = '';

    public function rules(): array
    {
        return $this->resourceRules();
    }

    public function setProject(Project $project): void
    {
        $this->project = $project;

        $this->project_name = $project->name;
        $this->project_desc = $project->desc ?? '';

        $this->fillResourcesFrom($project);
    }

    public function store(): Project
    {
        $this->validate();

        $project = auth()->user()->projects()->create([
            'name' => $this->project_name,
            'desc' => $this->project_desc
        ]);

        $this->syncResources($project);

        return $project;
    }

    public function update(): void
    {
        $this->validate();

        $this->project->update([
            'name' => $this->project_name,
            'desc' => $this->project_desc
        ]);

        $this->syncResources($this->project);
    }

    public function delete(): void
    {
        $this->deleteResources($this->project);
        $this->project->delete();
    }
}
