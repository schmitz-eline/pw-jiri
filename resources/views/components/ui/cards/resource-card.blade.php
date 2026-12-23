@props([
    'idx',
    'resource',
    'assignment'
])

@php
    use Illuminate\Support\Facades\Storage;
    use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

    $uploaded_file = $resource['file'] ?? null;

    $remove_file = $resource['remove_file'] ?? false;

    $existing_file = (
        ($resource['saved_type'] ?? null) === 'file'
        && ($resource['type'] ?? null) === 'file'
        && !$remove_file
    )
        ? ($resource['url'] ?? null)
        : null;

    $has_file = $uploaded_file instanceof TemporaryUploadedFile || !empty($existing_file);

    $filename = $uploaded_file instanceof TemporaryUploadedFile
        ? $uploaded_file->getClientOriginalName()
        : ($existing_file ? basename($existing_file) : '');

    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $resource_id = $resource['id'] ?? null;

    $download_url = $existing_file && $resource_id
        ? route('resources.download', $resource_id)
        : null;
@endphp

<div class="resources__card" wire:key="resource-{{ $resource['key'] }}">
    <div class="flex items-start justify-between">
        <span
            class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-linen rounded-full w-8 min-h-8">
            {{ $idx+1 }}
        </span>
        <button
            type="button"
            wire:click="removeResource({{ $idx }})"
            aria-label="{{ __('common.actions.remove_resource') }}"
            title="{{ __('common.actions.remove_resource') }}"
            class="cursor-pointer w-fit"
        >
            <x-icons.close width="24" height="24" color="var(--color-error)"/>
        </button>
    </div>

    <div class="grid grid-cols-3 gap-5">
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.resource_name') }}"
                type="text"
                id="resource-name-{{ $idx }}"
                placeholder="{{ empty($resource['name']) ? __('common.form.placeholders.resource_name') : '' }}"
                wire:model="form.resources.{{ $idx }}.name"
            />
            @error("form.resources.$idx.name")
            <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="crud-field">
            <div class="crud-field__content">
                <label for="resource-type-{{ $idx }}">
                    {{ __('common.form.labels.resource_type') }} *
                </label>
                <div
                    class="relative"
                    x-data="{
                        open: false,
                        justChanged: false,
                        expand: @js(__('common.actions.expand_select')),
                        collapse: @js(__('common.actions.collapse_select'))
                    }"
                    @click.outside="open = false"
                    wire:ignore.self
                >
                    <select
                        id="resource-type-{{ $idx }}"
                        wire:model.live="form.resources.{{ $idx }}.type"
                        required
                        class="bg-linen text-ash-brown text-xl font-semibold rounded-lg p-2 w-full cursor-pointer appearance-none"
                        :aria-label="open ? collapse : expand"
                        :title="open ? collapse : expand"
                        @click="if (!justChanged) open = !open"
                        @change="open = false; justChanged = true; setTimeout(() => justChanged = false, 150)"
                        @blur="open = false"
                        @keydown.escape="open = false"
                    >
                        <option value="link">{{ __('common.form.labels.resource_url') }}</option>
                        <option value="file">{{ __('common.form.labels.resource_file') }}</option>
                    </select>
                    <div class="absolute inset-y-0 right-2 pointer-events-none flex items-center">
                        <div
                            class="origin-center transition-transform duration-200"
                            :class="{ 'rotate-180': open }"
                        >
                            <x-icons.down width="20" height="12" color="var(--color-ash-brown)"/>
                        </div>
                    </div>
                </div>
            </div>
            @error("form.resources.$idx.type")
            <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="crud-field">
            @if(($resource['type'] ?? 'link') === 'file')
                <div class="crud-field__content">
                    <div class="flex items-center justify-between">
                        <label for="resource-file-{{ $idx }}">
                            {{ __('common.form.labels.resource_file') }} *
                        </label>

                        @if($has_file)
                            <div class="flex items-center gap-2 text-ash-brown text-xl font-semibold">
                                <span class="text-[14px] font-normal uppercase px-2 py-1 rounded-full w-fit bg-linen">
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
                                    wire:click="removeResourceFile({{ $idx }})"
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
                        for="resource-file-{{ $idx }}"
                        class="bg-linen rounded-lg p-2 cursor-pointer"
                    >
                        @if($has_file)
                            <div class="text-ash-brown text-xl font-semibold leading-[1.4]">
                                {{ __('common.actions.chose_other_file') }}
                            </div>
                        @else
                            <div class="text-ash-brown text-xl font-semibold leading-[1.4] truncate">
                                {{ __('common.actions.chose_file') }}
                            </div>
                        @endif
                    </label>

                    <input
                        type="file"
                        id="resource-file-{{ $idx }}"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip"
                        wire:model="form.resources.{{ $idx }}.file"
                        class="sr-only"
                        required
                    >
                </div>

                @error("form.resources.$idx.file")
                <p class="field__error">{{ $message }}</p>
                @enderror
            @else
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.resource_url') }}"
                    type="url"
                    id="resource-url-{{ $idx }}"
                    placeholder="{{ empty($resource['url']) ? __('common.form.placeholders.resource_url') : '' }}"
                    wire:model="form.resources.{{ $idx }}.url"
                />
                @error("form.resources.$idx.url")
                <p class="field__error">{{ $message }}</p>
                @enderror
            @endif
        </div>
    </div>
</div>
