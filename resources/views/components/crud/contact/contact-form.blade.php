@props(['action', 'form'])

<x-crud.form wire_submit="save">
    <div class="flex gap-10">
        <x-crud.photo-upload
            :contact="$form->contact"
            :photo="$form->contact_photo"
            :current_photo="$form->current_photo"
        />

        <div class="flex flex-col flex-1 gap-10">
            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.first_name') }}"
                    type="text"
                    id="contact-first-name"
                    placeholder="{{ $action === 'create' ? __('common.form.placeholders.first_name') : ''}}"
                    wire:model="form.contact_first_name"
                />
                @error('form.contact_first_name')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.last_name') }}"
                    type="text"
                    id="contact-last-name"
                    placeholder="{{ $action === 'create' ? __('common.form.placeholders.last_name') : ''}}"
                    wire:model="form.contact_last_name"
                />
                @error('form.contact_last_name')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.email') }}"
                    type="email"
                    id="contact-email"
                    placeholder="{{ $action === 'create' ? __('common.form.placeholders.email') : ''}}"
                    wire:model="form.contact_email"
                />
                @error('form.contact_email')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    @if($action === 'create')
        <x-form.submit-btn class="btn--default self-end mt-auto">
            {{ __('common.actions.save') }}
        </x-form.submit-btn>
    @elseif($action === 'edit')
        <div class="flex gap-5 items-center self-end w-fit mt-auto">
            <x-form.submit-btn class="btn--default border-2 border-ash-brown">
                {{ __('common.actions.save_changes') }}
            </x-form.submit-btn>

            <x-ui.delete-btn-w-confirm-modal
                message="{{ __('common.modal_messages.delete_contact') }}"
                action="delete"
            />
        </div>
    @endif
</x-crud.form>
