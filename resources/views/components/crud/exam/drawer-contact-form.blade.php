<x-crud.form wire_submit="saveContact">
    <div class="flex gap-10">
        <div class="flex flex-col flex-1 gap-10">
            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.first_name') }}"
                    type="text"
                    id="contact-first-name"
                    placeholder="{{ __('common.form.placeholders.first_name') }}"
                    wire:model="contactForm.contact_first_name"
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
                    placeholder="{{ __('common.form.placeholders.last_name') }}"
                    wire:model="contactForm.contact_last_name"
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
                    placeholder="{{ __('common.form.placeholders.email') }}"
                    wire:model="contactForm.contact_email"
                />
                @error('form.contact_email')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="flex gap-5 items-center self-end w-fit mt-auto">
        <button
            type="button"
            class="btn btn--secondary"
            @click="$dispatch('close-drawer')"
        >
            {{ __('common.actions.cancel') }}
        </button>

        <x-form.submit-btn class="btn--default border-2 border-ash-brown">
            {{ __('common.actions.save') }}
        </x-form.submit-btn>
    </div>
</x-crud.form>
