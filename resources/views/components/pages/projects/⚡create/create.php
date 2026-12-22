<?php

use App\Livewire\Forms\ProjectForm;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('common.projects.page_titles.create')]
class extends Component {

    use AuthorizesRequests, WithFileUploads;

    public ProjectForm $form;

    public function mount(): void
    {
        $this->authorize('create', Project::class);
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
        $this->form->removeResourceFile($index);
    }

    public function save(): void
    {
        $project = $this->form->store();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.project_created')]
        );
        $this->redirectRoute('projects.edit', $project);
    }
};
