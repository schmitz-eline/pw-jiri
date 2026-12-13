<main class="app__main-content relative">
    <h1 class="primary-title">{{ $project->name }}</h1>

    <x-crud.form wire_submit="save">
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.project_name') }}"
                type="text"
                id="project-name"
                wire:model="form.project_name"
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
                        wire:model="form.project_desc"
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

        <x-ui.cards.resource-cards-list
            :resources="$form->resources"
        />

        <div class="flex gap-5 items-center self-end w-fit mt-auto">
            <x-form.submit-btn class="btn--default border-2 border-ash-brown">
                {{ __('common.actions.save') }}
            </x-form.submit-btn>

            <x-ui.delete-btn-w-confirm-modal
                message="{{ __('common.modal_messages.delete_project') }}"
                action="delete"
            />
        </div>
    </x-crud.form>

    <x-ui.back-link href="{{ route('projects.index') }}">
        {{ __('common.actions.back_to_projects') }}
    </x-ui.back-link>
</main>
