@props(['wire_submit'])

<form
    wire:submit.prevent="{{ $wire_submit }}"
    {{ $attributes->merge(['class' => 'crud-form']) }}
>
    {{ $slot }}
</form>
