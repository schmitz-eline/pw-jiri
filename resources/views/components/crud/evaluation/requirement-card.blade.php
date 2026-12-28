@props([
    'idx',
    'requirement',
    'implementation'
])

@php
    use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

    $field = "form.implementations.$implementation->id.requirements.$requirement->id";
    $id = "requirement-$implementation->id-$requirement->id";

    $resource = $implementation->resources->firstWhere('requirement_id', $requirement->id);

    $uploaded_file = data_get(
        $this->form->implementations,
        "$implementation->id.requirements.$requirement->id.file"
    );

    $remove_file = data_get(
        $this->form->implementations,
        "$implementation->id.requirements.$requirement->id.remove_file"
    );

    $existing_file = $resource?->type === 'file'
        ? $resource->url
        : null;

    $has_file = !$remove_file && (
        $uploaded_file instanceof TemporaryUploadedFile
        || !empty($existing_file)
        );

    $filename = $uploaded_file instanceof TemporaryUploadedFile
        ? $uploaded_file->getClientOriginalName()
        : ($existing_file ? basename($existing_file) : '');

    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $download_url = $existing_file && !$remove_file && $resource
        ? route('resources.download', $resource)
        : null;

    $is_missing = data_get(
        $this->form->implementations,
        "$implementation->id.requirements.$requirement->id.is_missing",
        false
    );
@endphp

<div class="bg-linen rounded-lg flex flex-col p-4 gap-8 min-h-full">
    <div class="flex flex-col gap-10">
        <div class="flex flex-wrap gap-5 text-xl font-semibold">
            <div class="flex items-center gap-3">
                <span class="flex items-center justify-center text-ash-brown bg-pale-oak rounded-full w-8 min-h-8">
                    {{ $idx + 1 }}
                </span>
                <span class="text-shadow-grey">
                    {{ $requirement->name }}
                </span>
            </div>

            <label class="flex items-center gap-2 cursor-pointer text-ash-brown leading-none">
                {{ __('common.evaluation.missing') }}
                <input
                    type="checkbox"
                    wire:model.live="{{ $field }}.is_missing"
                    class="cursor-pointer w-5 h-5 rounded-lg border-2 border-ash-brown form-checkbox focus:ring-ash-brown text-ash-brown"
                >
            </label>
        </div>

        @if($is_missing)
            <span class="text-ash-brown text-[14px] leading-none uppercase px-2 py-1 rounded-full w-fit bg-pale-oak">
                {{ __('common.evaluation.missing_submission') }}
            </span>
        @else
            <div class="crud-field">
                @if($requirement->type === 'file')
                    <div class="crud-field__content">
                        <div class="flex items-center justify-between">
                            <label for="{{ $id }}">
                                {{ __('common.form.labels.resource_file') }}
                            </label>

                            @if($has_file)
                                <div class="flex items-center gap-2 text-ash-brown text-xl font-semibold">
                                <span
                                    class="text-[14px] font-normal uppercase px-2 py-1 rounded-full w-fit bg-pale-oak">
                                    .{{ $extension }}
                                </span>
                                    @if($download_url && !$uploaded_file)
                                        <a href="{{ $download_url }}" download class="underline">
                                            {{ __('common.resources.download') }}
                                        </a>
                                    @else
                                        <span>{{ __('common.resources.selected_file') }}</span>
                                    @endif
                                    <button
                                        type="button"
                                        wire:click="removeRequirementFile('{{ $implementation->id }}', '{{ $requirement->id }}')"
                                        aria-label="{{ __('common.actions.remove_file') }}"
                                        title="{{ __('common.actions.remove_file') }}"
                                        class="cursor-pointer"
                                    >
                                        <x-icons.close width="20" height="20" color="var(--color-error)"/>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <label
                            for="{{ $id }}"
                            class="bg-pale-oak rounded-lg p-2 cursor-pointer"
                        >
                            <div class="text-ash-brown text-xl font-semibold leading-[1.4]">
                                {{ $has_file ? __('common.actions.chose_other_file') : __('common.actions.chose_file') }}
                            </div>
                        </label>

                        <input
                            type="file"
                            id="{{ $id }}"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip"
                            wire:model="{{ $field }}.file"
                            class="sr-only"
                        >
                    </div>

                    @error("$field.file")
                    <p class="field__error">{{ $message }}</p>
                    @enderror

                    @error($field)
                    <p class="field__error">{{ $message }}</p>
                    @enderror

                @else
                    <x-crud.input-w-label
                        label="{{ __('common.form.labels.resource_url') }}"
                        type="url"
                        id="{{ $id }}"
                        placeholder="{{ __('common.form.placeholders.resource_url') }}"
                        wire:model="{{ $field }}.url"
                        :required="false"
                    />

                    @error("$field.url")
                    <p class="field__error">{{ $message }}</p>
                    @enderror

                    @error($field)
                    <p class="field__error">{{ $message }}</p>
                    @enderror
                @endif
            </div>
        @endif
    </div>
</div>
