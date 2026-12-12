@props(['label', 'entity'])

<form wire:submit.prevent class="search-form">
    <label for="search-{{ $entity }}" class="sr-only">{{ $label }}</label>
    <input
        type="search"
        id="search-{{ $entity }}"
        wire:model.live.debounce.300ms="search"
        {{ $attributes }}
    />
    <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
</form>
