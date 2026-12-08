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

    <div class="grid grid-cols-[400px_1fr] gap-5">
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
        </div>
    </div>
</article>
