<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
    public ?Contact $contact;

    #[Validate('required|min:5')]
    public $contact_first_name = '';

    #[Validate('required|min:5')]
    public $contact_last_name = '';

    #[Validate('required|email')]
    public $contact_email = '';

    #[Validate('nullable|image|max:2048')]
    public $contact_photo = null;

    public ?string $current_photo = null;
    public bool $remove_photo = false;

    public function setContact(Contact $contact): void
    {
        $this->contact = $contact;

        $this->contact_first_name = $contact->first_name;
        $this->contact_last_name = $contact->last_name;
        $this->contact_email = $contact->email;
        $this->current_photo = $contact->image;
    }

    public function removePhoto(): void
    {
        $this->reset('contact_photo');
        $this->current_photo = null;
        $this->remove_photo = true;
    }

    public function store(): Contact
    {
        $this->validate();

        $photoPath = $this->contact_photo
            ? $this->contact_photo->store('contacts', 'public')
            : null;

        return auth()->user()->contacts()->create([
            'first_name' => $this->contact_first_name,
            'last_name' => $this->contact_last_name,
            'email' => $this->contact_email,
            'image' => $photoPath,
        ]);
    }

    public function update(): void
    {
        $this->validate();

        $photoPath = $this->current_photo;

        if ($this->contact_photo) {
            if ($this->contact?->image) {
                Storage::disk('public')->delete($this->contact->image);
            }
            $photoPath = $this->contact_photo->store('contacts', 'public');
        } elseif ($this->remove_photo) {
            if ($this->contact?->image) {
                Storage::disk('public')->delete($this->contact->image);
            }
            $photoPath = null;
        }

        $this->contact->update([
            'first_name' => $this->contact_first_name,
            'last_name' => $this->contact_last_name,
            'email' => $this->contact_email,
            'image' => $photoPath,
        ]);
    }

    public function delete(): void
    {
        if ($this->contact?->image) {
            Storage::disk('public')->delete($this->contact->image);
        }

        $this->contact->delete();
    }
}
