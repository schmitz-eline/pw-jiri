<main class="app__main-content relative">
    <h1 class="primary-title">{{ strtoupper($contact->last_name) . ' ' . $contact->first_name }}</h1>

    <x-crud.form wire_submit="save">
        <div class="flex gap-10">
            <x-crud.photo-upload
                :photo="$form->contact_photo"
                :current_photo="$form->current_photo"
            />

            <div class="flex flex-col flex-1 gap-10">
                <div class="crud-field">
                    <x-crud.input-w-label
                        label="{{ __('common.form.labels.first_name') }}"
                        type="text"
                        name="contact_first_name"
                        id="contact-first-name"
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
                        name="contact_last_name"
                        id="contact-last-name"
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
                        name="contact_email"
                        id="contact-email"
                        wire:model="form.contact_email"
                    />
                    @error('form.contact_email')
                    <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex gap-5 items-center self-end w-fit mt-auto">
            <x-form.submit-btn class="btn--default border-2 border-ash-brown">
                {{ __('common.actions.save') }}
            </x-form.submit-btn>

            <x-crud.delete-btn
                message="{{ __('common.modal_messages.delete_contact') }}"
                action="delete"
            />
        </div>
    </x-crud.form>

    <x-ui.back-link href="{{ route('contacts.index') }}">
        {{ __('common.actions.back_to_contacts') }}
    </x-ui.back-link>
</main>
