@props(['label', 'entity'])

@php
    $id = 'search-' . $entity;
    $search_model = 'search_' . $entity;
@endphp

<form wire:submit.prevent class="search-form">
    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
    <input
        type="search"
        id="{{ $id }}"
        wire:model.live.debounce.300ms="{{ $search_model }}"
        {{ $attributes }}
    />
    <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
</form>
