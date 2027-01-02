@props(['name', 'date', 'time'])

@php
    $class = 'text-shadow-grey text-xl font-semibold bg-pale-oak rounded-lg p-2 flex items-center gap-3'
@endphp

<div class="flex flex-col gap-5">
    <span class="{{ $class }}">
        {{ $name }}
    </span>
    <div class="grid grid-cols-2 gap-5">
        <span class="{{ $class }}">
            <x-icons.date width="20" height="20" color="var(--color-ash-brown)"/>
            {{ $date }}
        </span>
        <span class="{{ $class }}">
            <x-icons.time width="20" height="20" color="var(--color-ash-brown)"/>
            {{ $time }}
        </span>
    </div>
</div>
