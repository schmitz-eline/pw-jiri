@props(['href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn sidebar__link']) }}>
    {{ $slot }}
</a>
