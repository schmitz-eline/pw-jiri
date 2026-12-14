<main class="app__main-content relative">
    <h1 class="primary-title">{{ mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name }}</h1>

    <x-crud.contact.contact-form action="edit" :form="$form"/>

    <x-ui.back-link href="{{ route('contacts.index') }}">
        {{ __('common.actions.back_to_contacts') }}
    </x-ui.back-link>
</main>
