@props(['id', 'name', 'label'])

<form wire:submit.prevent class="search-form">
    <label for="{{ $id }}" class="sro">{{ $label }}</label>
    <input
        type="search"
        id="{{ $id }}"
        name="{{ $name }}"
        wire:model.live="search"
        placeholder="{{ __('common.form.placeholders.search') }}"
    />
    <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
</form>
