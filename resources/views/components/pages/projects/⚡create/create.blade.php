<main class="app__main-content relative">
    <h1 class="primary-title">{{ __('common.projects.headings.create') }}</h1>

    <x-crud.form wire_submit="save">
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.project_name') }}"
                type="text"
                id="project-name"
                placeholder="{{ __('common.form.placeholders.project_name') }}"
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

        <x-ui.cards.resource-cards-list
            :resources="$form->resources"
        />

        {{--
        <div class="flex flex-col gap-10">
            @if(!empty($form->resources))
                <ol class="flex flex-col gap-10">
                    @foreach($form->resources as $index => $resource)
                        <li class="grid grid-cols-4 gap-5">
                            <span class="text-shadow-grey text-xl font-semibold leading-none">
                                {{ __('common.form.labels.resource_index', ['index' => $index+1]) }}
                            </span>

                            <div class="crud-field">
                                <x-crud.input-w-label
                                    label="{{ __('common.form.labels.resource_name') }}"
                                    type="text"
                                    id="resource-name-{{ $index }}"
                                    placeholder="{{ __('common.form.placeholders.resource_name') }}"
                                    wire:model="form.resources.{{ $index }}.name"
                                />
                                @error("form.resources.$index.name")
                                <p class="field__error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="crud-field">
                                <x-crud.input-w-label
                                    label="{{ __('common.form.labels.resource_url') }}"
                                    type="url"
                                    id="resource-url-{{ $index }}"
                                    placeholder="{{ __('common.form.placeholders.resource_url') }}"
                                    wire:model="form.resources.{{ $index }}.url"
                                />
                                @error("form.resources.$index.url")
                                <p class="field__error">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="button"
                                wire:click="removeResource({{ $index }})"
                                aria-label="{{ __('common.actions.remove_resource') }}"
                                title="{{ __('common.actions.remove_resource') }}"
                                class="cursor-pointer h-fit"
                            >
                                <x-icons.close width="24" height="24" color="var(--color-error)"/>
                            </button>
                        </li>
                    @endforeach
                </ol>
            @endif

            <x-ui.add-btn wire:click="addResource">{{ __('common.actions.add_resource') }}</x-ui.add-btn>
        </div>
        --}}

        <x-form.submit-btn class="btn--default self-end mt-auto">
            {{ __('common.actions.save') }}
        </x-form.submit-btn>
    </x-crud.form>

    <x-ui.back-link href="{{ route('projects.index') }}">
        {{ __('common.actions.back_to_projects') }}
    </x-ui.back-link>
</main>
