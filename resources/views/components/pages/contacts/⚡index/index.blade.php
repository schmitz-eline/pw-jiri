<main class="app__main-content">
    <div class="flex items-center gap-10">
        <h1 class="primary-title">{{ __('common.contacts.headings.index') }} ({{ $this->contacts->total() }})</h1>
        <x-form.search-input
            label="{{ __('common.form.labels.search_contact') }}"
            entity="contact"
            placeholder="{{ __('common.form.placeholders.search_contact') }}"
        />
        <x-ui.btn-link
            wire:navigate
            href="{{ route('contacts.create') }}"
            class="bg-ash-brown text-linen"
        >
            <x-icons.more width="20" height="20" color="var(--color-linen)"/>
            {{ __('common.actions.create_contact') }}
        </x-ui.btn-link>
    </div>

    <x-ui.contacts-table
        :contacts="$this->contacts"
        :column="$this->column"
        :order="$this->order"
    />

    @if($this->contacts->hasPages())
        <div>
            {{ $this->contacts->links('components.ui.pagination', ['results' => 'Contacts']) }}
        </div>
    @endif
</main>
