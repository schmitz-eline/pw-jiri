<x-crud.form wire_submit="saveProject">
    <div class="crud-field">
        <x-crud.input-w-label
            label="{{ __('common.form.labels.project_name') }}"
            type="text"
            id="project-name"
            placeholder="{{ __('common.form.placeholders.project_name') }}"
            wire:model="projectForm.project_name"
        />
        @error('form.project_name')
        <p class="field__error">{{ $message }}</p>
        @enderror
    </div>

    <div class="crud-field">
        <div class="crud-field__content">
            <label for="project-desc">{{ __('common.form.labels.project_desc') }}</label>
            <div class="relative">
                    <textarea
                        id="project-desc"
                        rows="10"
                        wire:model="projectForm.project_desc"
                        placeholder="{{ __('common.form.placeholders.project_desc') }}"
                    ></textarea>
                <x-icons.textarea-resize
                    width="36"
                    height="36"
                    color="var(--color-ash-brown)"
                />
            </div>
        </div>
        @error('form.project_desc')
        <p class="field__error">{{ $message }}</p>
        @enderror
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
