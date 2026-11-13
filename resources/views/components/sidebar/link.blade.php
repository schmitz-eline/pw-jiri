@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge([
    'class' => 'btn sidebar__link' . ($active ? ' sidebar__link--active' : '')
    ]) }}>
    {{ $slot }}
</a>
