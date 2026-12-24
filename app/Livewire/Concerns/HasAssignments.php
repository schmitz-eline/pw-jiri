<?php

namespace App\Livewire\Concerns;

use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;

trait HasAssignments
{
    public string $assignments_search = '';

    public function searchProjects(string $term): Collection
    {
        return auth()->user()->projects()
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', $term);
            })->orderBy('name')
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function availableAssignments(): Collection
    {
        if (strlen(trim($this->assignments_search)) < 2) {
            return collect();
        }

        return $this->searchProjects(
            '%' . trim($this->assignments_search) . '%'
        );
    }

    public function addProject(string $project_id): void
    {
        $project = Project::findOrFail($project_id);

        if (collect($this->form->assignments)->contains('id', $project->id)) {
            return;
        }

        $this->form->assignments[] = [
            'id' => $project->id,
            'name' => $project->name,
            'desc' => $project->desc,
            'coefficient' => 1,
            'requirements' => [
                [
                    'id' => null,
                    'key' => Str::uuid()->toString(),
                    'name' => '',
                    'type' => 'link'
                ]
            ]
        ];

        $this->assignments_search = '';
    }

    public function removeProject(string $project_id): void
    {
        $this->form->assignments = collect($this->form->assignments)
            ->reject(
                fn($assignment) => $assignment['id'] === $project_id
            )
            ->values()
            ->toArray();
    }
}
