<?php

use App\Livewire\Forms\ProjectForm;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('common.projects.page_titles.edit')]
class extends Component {

    use AuthorizesRequests, WithFileUploads;

    public Project $project;
    public ProjectForm $form;

    public function mount(Project $project): void
    {
        $this->project = $project->load([
            'exams' => fn ($query) => $query->orderByDesc('date')
        ]);

        $this->form->setProject($project);
    }

    public function addResource(): void
    {
        $this->form->addResource();
    }

    public function removeResource(int $index): void
    {
        $this->form->removeResource($index);
    }

    public function removeResourceFile(int $index): void
    {
        $this->authorize('update', $this->project);
        $this->form->removeResourceFile($index);
    }

    public function save(): void
    {
        $this->authorize('update', $this->form->project);
        $this->form->update();
        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.project_updated')
        );
    }

    public function delete(): void
    {
        $this->authorize('delete', $this->form->project);
        $this->form->delete();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.project_deleted')]
        );
        $this->redirectRoute('projects.index');
    }
};
