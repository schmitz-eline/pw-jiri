<main class="app__main-content">
    <div class="flex items-center gap-10">
        <h1 class="primary-title">{{ __('common.exams.headings.index') }}</h1>
        <x-form.search-input
            label="{{ __('common.form.labels.search_exam') }}"
            entity="exam"
            placeholder="{{ __('common.form.placeholders.search_exam') }}"
        />
        <x-ui.btn-link
                wire:navigate
                href="{{ route('exams.create') }}"
                class="bg-ash-brown text-linen"
        >
            <x-icons.more width="20" height="20" color="var(--color-linen)"/>
            {{ __('common.actions.create_exam') }}
        </x-ui.btn-link>
    </div>

    <x-ui.cards.exam-cards-list category="ongoing" :exams="$this->ongoingExams">
        {{ __('common.exams.cards.section_titles.ongoing') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.ongoing') }}</x-slot:empty_exams>
    </x-ui.cards.exam-cards-list>
    <x-ui.cards.exam-cards-list category="draft" :exams="$this->draftExams">
        {{ __('common.exams.cards.section_titles.draft') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.draft') }}</x-slot:empty_exams>
    </x-ui.cards.exam-cards-list>
    <x-ui.cards.exam-cards-list category="upcoming" :exams="$this->upcomingExams">
        {{ __('common.exams.cards.section_titles.upcoming') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.upcoming') }}</x-slot:empty_exams>
    </x-ui.cards.exam-cards-list>
    <x-ui.cards.exam-cards-list category="past" :exams="$this->pastExams">
        {{ __('common.exams.cards.section_titles.past') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.past') }}</x-slot:empty_exams>
    </x-ui.cards.exam-cards-list>
</main>
