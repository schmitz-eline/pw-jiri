@props([
    'contact' => null,
    'photo' => null,
    'current_photo' => null,
    'wire_model' => 'form.contact_photo',
    'remove_action' => 'removePhoto',
    'id' => 'contact-photo'
])

@php
    use App\Services\ImageVariants;
    use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
    use Illuminate\Support\Facades\Storage;

    $isTemporary = $photo instanceof TemporaryUploadedFile;

    $src = $isTemporary
        ? $photo->temporaryUrl()
        : ($contact && $current_photo
            ? route('contacts.photo', ['contact' => $contact, 'width' => 240])
            : null
        );

    $srcset = $isTemporary || !$contact || !$current_photo
        ? null
        : ImageVariants::srcset($contact);
@endphp

<div class="crud-field">
    <div class="crud-field__content">
        @if($photo || $current_photo)
            <div class="relative w-fit">
                <figure class="w-60 rounded-lg overflow-hidden">
                    {{-- TODO: Ajouter les autres sizes --}}
                    <img
                        src="{{ $src }}"
                        @if($srcset)
                            srcset="{{ $srcset }}"
                            sizes="240px"
                        @endif
                        alt=""
                        class="block w-full h-auto"
                    />
                </figure>

                <button
                    type="button"
                    wire:click="{{ $remove_action }}"
                    aria-label="{{ __('common.actions.delete_photo') }}"
                    title="{{ __('common.actions.delete_photo') }}"
                    class="absolute top-3 right-3 cursor-pointer z-10"
                >
                    <x-icons.close width="24" height="24" color="var(--color-error)"/>
                </button>
            </div>
        @else
            <x-icons.photo width="240" height="240" color="var(--color-dusty-taupe)" bg="var(--color-pale-oak)"/>
        @endif

        <label for="{{ $id }}" class="photo-label btn btn--default">
            {{ ($photo || $current_photo) ? __('common.actions.change_photo') : __('common.actions.chose_photo') }}
        </label>
        <input type="file" id="{{ $id }}" name="contact_photo" wire:model="{{ $wire_model }}" accept="image/*"
               class="sr-only"/>
    </div>
    @error($wire_model)
    <p class="field__error">{{ $message }}</p>
    @enderror
</div>
