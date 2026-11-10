@props(['action', 'method'])

<form action="{{ $action }}" method="{{ $method }}" {{ $attributes->merge(['class' => 'form']) }}>
    @csrf
    {{ $slot }}
</form>
