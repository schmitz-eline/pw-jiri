<?php

namespace App\Livewire\Forms;

use App\Jobs\OptimizeImageJob;
use App\Models\Contact;
use App\Services\ImageVariants;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class ContactForm extends Form
{
    public ?Contact $contact = null;

    #[Validate('required|max:255')]
    public string $contact_first_name = '';

    #[Validate('required|max:255')]
    public string $contact_last_name = '';

    #[Validate('required|email')]
    public string $contact_email = '';

    #[Validate('nullable|image|max:5120')]
    public ?TemporaryUploadedFile $contact_photo = null;

    public ?string $current_photo = null;
    public bool $remove_photo = false;

    public function setContact(Contact $contact): void
    {
        $this->contact = $contact;

        $this->contact_first_name = $contact->first_name;
        $this->contact_last_name = $contact->last_name;
        $this->contact_email = $contact->email;
        $this->current_photo = $contact->photo;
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

        $photo_path = $this->contact_photo
            ? $this->contact_photo->store('contact-photos/raw', 'public')
            : null;

        $contact = auth()->user()->contacts()->create([
            'first_name' => $this->contact_first_name,
            'last_name' => $this->contact_last_name,
            'email' => $this->contact_email,
            'photo' => $photo_path,
        ]);

        if ($photo_path) {
            OptimizeImageJob::dispatch($contact, 'photo', $photo_path, 'contact-photos');
        }

        return $contact;
    }

    public function update(): void
    {
        $this->validate();

        $photo_path = $this->current_photo;
        $has_new_photo = false;

        if ($this->contact_photo) {
            if ($this->contact?->photo) {
                ImageVariants::delete($this->contact->photo);
            }
            $photo_path = $this->contact_photo->store('contact-photos/raw', 'public');
            $has_new_photo = true;

        } elseif ($this->remove_photo) {
            if ($this->contact?->photo) {
                ImageVariants::delete($this->contact->photo);
            }
            $photo_path = null;
        }

        $this->contact->update([
            'first_name' => $this->contact_first_name,
            'last_name' => $this->contact_last_name,
            'email' => $this->contact_email,
            'photo' => $photo_path,
        ]);

        if ($has_new_photo && $photo_path) {
            OptimizeImageJob::dispatch($this->contact, 'photo', $photo_path, 'contact-photos');
        }
    }

    public function delete(): void
    {
        if ($this->contact?->photo) {
            ImageVariants::delete($this->contact->photo);
        }

        $this->contact->delete();
    }
}
