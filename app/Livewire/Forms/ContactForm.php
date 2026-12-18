<?php

namespace App\Livewire\Forms;

use App\Jobs\DeleteStoredFileJob;
use App\Jobs\OptimizeImageJob;
use App\Models\Contact;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;
use Throwable;

class ContactForm extends Form
{
    public ?Contact $contact = null;

    #[Validate('required|max:255')]
    public string $contact_first_name = '';

    #[Validate('required|max:255')]
    public string $contact_last_name = '';

    #[Validate('required|email')]
    public string $contact_email = '';

    #[Validate('nullable|image|mimes:jpg,jpeg,png,webp|max:5120')]
    public ?TemporaryUploadedFile $contact_photo = null;

    public ?string $current_photo = null;
    public bool $remove_photo = false;

    private function disk(): string
    {
        return config('filesystems.uploads_disk');
    }

    private function storePhoto(): ?string
    {
        return $this->contact_photo?->store(
            'contact-photos/raw',
            $this->disk()
        );
    }

    private function optimizePhoto(Contact $contact, ?string $path): void
    {
        if ($path) {
            OptimizeImageJob::dispatch(
                $contact->id,
                $path
            )->afterCommit();
        }
    }

    private function deleteOldPhoto(?string $path): void
    {
        if ($path) {
            DeleteStoredFileJob::dispatch($path)
                ->delay(now()->addMinutes(5))
                ->afterCommit();
        }
    }

    public function setContact(Contact $contact): void
    {
        $this->contact = $contact;

        $this->contact_first_name = $contact->first_name;
        $this->contact_last_name = $contact->last_name;
        $this->contact_email = $contact->email;

        $this->current_photo = $contact->photo;
        $this->contact_photo = null;
        $this->remove_photo = false;
    }

    public function removePhoto(): void
    {
        $this->contact_photo = null;
        $this->current_photo = null;
        $this->remove_photo = true;
    }

    /**
     * @throws Throwable
     */
    public function store(): Contact
    {
        $this->validate();

        $photo = $this->storePhoto();

        try {
            $contact = auth()->user()->contacts()->create([
                'first_name' => $this->contact_first_name,
                'last_name' => $this->contact_last_name,
                'email' => $this->contact_email,
                'photo' => $photo,
            ]);
        } catch (Throwable $exception) {
            if ($photo) {
                Storage::disk($this->disk())->delete($photo);
            }

            throw $exception;
        }

        $this->optimizePhoto($contact, $photo);

        return $contact;
    }

    /**
     * @throws Throwable
     */
    public function update(): void
    {
        $this->validate();

        if (!$this->contact) {
            return;
        }

        $oldPhoto = $this->contact->photo;
        $newPhoto = $this->storePhoto();

        $photo = $newPhoto
            ?: ($this->remove_photo ? null : $oldPhoto);

        try {
            $this->contact->update([
                'first_name' => $this->contact_first_name,
                'last_name' => $this->contact_last_name,
                'email' => $this->contact_email,
                'photo' => $photo,
            ]);
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk($this->disk())->delete($newPhoto);
            }

            throw $exception;
        }

        $this->optimizePhoto($this->contact, $newPhoto);

        if ($oldPhoto && $oldPhoto !== $photo) {
            $this->deleteOldPhoto($oldPhoto);
        }

        $this->current_photo = $photo;
        $this->contact_photo = null;
        $this->remove_photo = false;
    }

    public function delete(): void
    {
        if (!$this->contact) {
            return;
        }

        $photo = $this->contact->photo;

        $this->contact->delete();

        $this->deleteOldPhoto($photo);

        $this->contact = null;
        $this->current_photo = null;
        $this->contact_photo = null;
        $this->remove_photo = false;
    }
}
