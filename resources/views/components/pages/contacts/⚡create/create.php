<?php

use App\Livewire\Forms\ContactForm;
use App\Models\Contact;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('common.contacts.page_titles.create')]
class extends Component {

    use AuthorizesRequests;
    use WithFileUploads;

    public ContactForm $form;

    public function mount(): void
    {
        $this->authorize('create', Contact::class);
    }

    public function removePhoto(): void
    {
        $this->form->removePhoto();
    }

    public function save()
    {
        $contact = $this->form->store();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.contact_created')]
        );
        return $this->redirect(route('contacts.edit', $contact));
    }
};
