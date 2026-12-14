<main class="app__main-content">
    <div class="flex items-center gap-10">
        <h1 class="primary-title">{{ __('common.projects.headings.index') }} ({{ $this->projects->count() }})</h1>
        <x-form.search-input
            label="{{ __('common.form.labels.search_project') }}"
            entity="project"
            placeholder="{{ __('common.form.placeholders.search_project') }}"
        />
        <x-ui.btn-link
            wire:navigate
            href="{{ route('projects.create') }}"
            class="bg-ash-brown text-linen"
        >
            <x-icons.more width="20" height="20" color="var(--color-linen)"/>
            {{ __('common.actions.create_project') }}
        </x-ui.btn-link>
    </div>

    <x-ui.cards.project-cards-list :projects="$this->projects"/>
</main>
