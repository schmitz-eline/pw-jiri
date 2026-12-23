@props(['contact'])

@php
    $src = $contact->photo
        ? route('contacts.photo', [
            'contact' => $contact,
            'width' => 240
        ])
        : null;
@endphp

<figure class="w-50 max-h-50 rounded-lg overflow-hidden">
    @if($src)
        {{-- TODO: Ajouter srcset et sizes --}}
        <img
            src="{{ $src }}"
            alt=""
            class="block w-full"
        >
    @else
        <x-icons.photo width="100%" height="100%" color="var(--color-dusty-taupe)" bg="var(--color-pale-oak)"/>
    @endif
</figure>
