<?php

use App\Livewire\Forms\ProjectForm;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('common.projects.page_titles.create')]
class extends Component {

    use AuthorizesRequests;

    public ProjectForm $form;

    public function mount(): void
    {
        $this->authorize('create', Project::class);
    }

    public function addResource(): void
    {
        $this->form->resources[] = [
            'name' => '',
            'url' => ''
        ];
    }

    public function removeResource(int $index): void
    {
        unset($this->form->resources[$index]);
        $this->form->resources = array_values($this->form->resources);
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
