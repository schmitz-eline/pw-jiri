<x-layout.layout page_title="{{ __('common.contacts.page_title') }}" layout="app">
    <h1 class="primary-title">{{ __('common.contacts.page_title') }}</h1>
    @if($contacts->isNotEmpty())
        @foreach($contacts as $contact)
            <p>{{ $contact->first_name }} {{ strtoupper($contact->last_name) }}</p>
            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
            <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
        @endforeach
    @else
        <p>Aucun contact à afficher</p>
    @endif
</x-layout.layout>
