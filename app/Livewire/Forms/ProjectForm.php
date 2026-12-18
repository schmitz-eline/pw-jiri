<?php

namespace App\Livewire\Forms;

use App\Livewire\Concerns\InteractsWithResources;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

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

    /**
     * @throws
     */
    public function store(): Project
    {
        $this->validate();
        $this->validateResourceNames();

        $uploadedPaths = [];
        $oldPaths = [];

        try {
            $project = DB::transaction(function () use (
                &$uploadedPaths,
                &$oldPaths
            ) {
                $project = auth()->user()->projects()->create([
                    'name' => $this->project_name,
                    'desc' => $this->project_desc,
                ]);

                $this->syncResources(
                    $project,
                    $uploadedPaths,
                    $oldPaths
                );

                return $project;
            });
        } catch (Throwable $exception) {
            $this->deleteFiles($uploadedPaths);
            throw $exception;
        }

        $this->deleteFiles($oldPaths);

        return $project;
    }

    /**
     * @throws
     */
    public function update(): void
    {
        $this->validate();
        $this->validateResourceNames();

        if (!$this->project) {
            return;
        }

        $uploadedPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use (
                &$uploadedPaths,
                &$oldPaths
            ) {
                $this->project->update([
                    'name' => $this->project_name,
                    'desc' => $this->project_desc,
                ]);

                $this->syncResources(
                    $this->project,
                    $uploadedPaths,
                    $oldPaths
                );
            });
        } catch (Throwable $exception) {
            $this->deleteFiles($uploadedPaths);
            throw $exception;
        }

        $this->deleteFiles($oldPaths);

        $this->setProject(
            $this->project->fresh()->load('resources')
        );
    }

    /**
     * @throws
     */
    public function delete(): void
    {
        if (!$this->project) {
            return;
        }

        $oldPaths = [];

        DB::transaction(function () use (&$oldPaths) {
            $this->deleteResources(
                $this->project,
                $oldPaths
            );

            $this->project->delete();
        });

        $this->deleteFiles($oldPaths);

        $this->project = null;
        $this->resources = [];
    }
}
