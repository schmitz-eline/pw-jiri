@props([
    'label',
    'type',
    'name',
    'id',
    'placeholder',
    'required' => true,
    ])

<div class="field">
    <div class="field__content">
        <label for="{{ $id }}">
            {{ $label }} @if($required) * @endif
        </label>
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $id }}"
            placeholder="{{ $placeholder }}"
            value="{{ $type !== 'password' ? old($name) : '' }}"
            @required($required)
        >
    </div>

    @error($name)
    <p class="field__error">{{ $message }}</p>
    @enderror
</div>
