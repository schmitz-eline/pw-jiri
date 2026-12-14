<main class="app__main-content relative">
    <h1 class="primary-title">{{ __('common.contacts.headings.create') }}</h1>

    <x-crud.contact.contact-form action="create" :form="$form"/>

    <x-ui.back-link href="{{ route('contacts.index') }}">
        {{ __('common.actions.back_to_contacts') }}
    </x-ui.back-link>
</main>
