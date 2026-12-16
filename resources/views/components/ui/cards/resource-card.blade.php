@props([
    'idx',
    'resource'
])

<article class="resources__card">
    <div class="flex items-start justify-between">
        <h3 class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-linen rounded-full w-8 min-h-8">
            {{ $idx+1 }}
        </h3>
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

    <div class="grid grid-cols-[300px_160px_1fr] gap-5">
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
                    x-data="{ open: false, justChanged: false }"
                    @click.outside="open = false"
                    wire:ignore.self
                >
                    <select
                        id="resource-type-{{ $idx }}"
                        wire:model.live="form.resources.{{ $idx }}.type"
                        required
                        class="bg-linen text-ash-brown text-xl font-semibold rounded-lg p-2 w-full cursor-pointer appearance-none"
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
                            <x-icons.select-down width="20" height="12" color="var(--color-ash-brown)"/>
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
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.resource_file') }}"
                    type="file"
                    id="resource-file-{{ $idx }}"
                    wire:model="form.resources.{{ $idx }}.file"
                />

                <p
                    wire:loading
                    wire:target="form.resources.{{ $idx }}.file"
                    class="feedback"
                >
                    {{ __('common.loading') }}
                </p>

                @if(!empty($resource['url']))
                    <div>
                        <span>{{ __('common.resources.current_file') }}</span>
                        <a
                            href="{{ \Illuminate\Support\Facades\Storage::url($resource['url']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="{{ __('common.resources.file_link_title') }}"
                            aria-label="{{ __('common.resources.file_link_title') }}"
                        >
                            {{ basename($resource['url']) }}
                        </a>
                    </div>
                @endif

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
</article>
