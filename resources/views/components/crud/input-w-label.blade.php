@props([
    'label',
    'type',
    'name',
    'id',
    'required' => true,
])

<div class="crud-field__content {{ $type === 'date' || $type === 'time' ? 'relative' : '' }}">
    <label for="{{ $id }}">
        {{ $label }} @if($required)
            *
        @endif
    </label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        @required($required)
        {{ $attributes }}
    >

    @if($type === 'date' || $type === 'time')
        <span
            class="absolute bottom-3 right-3 bg-white cursor-pointer"
            onclick="try { document.getElementById('{{ $id }}').showPicker(); } catch (e) {}"
        >
            @switch($type)
                @case('date')
                    <x-icons.date width="20" height="20" color="var(--color-ash-brown)"/>
                    @break

                @case('time')
                    <x-icons.time width="20" height="20" color="var(--color-ash-brown)"/>
                    @break
            @endswitch
        </span>
    @endif
</div>
