@props(['href', 'title'])

<a href="{{ $href }}" title="{{ $title }}" {{ $attributes->merge(['class' => 'btn']) }}>
    {{ $slot }}
</a>
