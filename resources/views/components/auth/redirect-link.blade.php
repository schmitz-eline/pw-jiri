@props(['href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'underline']) }}>
    {{ $slot }}
</a>
