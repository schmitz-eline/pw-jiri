<?php

use App\Livewire\Forms\ContactForm;
use App\Models\Contact;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('common.contacts.page_titles.edit')]
class extends Component {

    public Contact $contact;
    public ContactForm $form;

    use AuthorizesRequests;
    use WithFileUploads;

    public function mount(Contact $contact): void
    {
        $this->contact = $contact->load([
            'exams' => fn ($query) => $query->orderByDesc('date')
        ]);

        $this->form->setContact($contact);
    }

    public function removePhoto(): void
    {
        $this->form->removePhoto();
    }

    public function save(): void
    {
        $this->authorize('update', $this->form->contact);
        $this->form->update();
        $this->dispatch(
            'success-message',
            message: __('common.modal_messages.contact_updated')
        );
    }

    public function delete(): void
    {
        $this->authorize('delete', $this->form->contact);
        $this->form->delete();
        session()->flash(
            'success-message',
            ['message' => __('common.modal_messages.contact_deleted')]
        );
        $this->redirectRoute('contacts.index');
    }
};
