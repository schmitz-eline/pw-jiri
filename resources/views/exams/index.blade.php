<x-layout.layout page_title="{{ __('common.exams.page_title') }}" layout="app">
    <h1 class="primary-title">{{ __('common.exams.page_title') }}</h1>

    <x-ui.exam-cards-list category="ongoing" :exams="$ongoingExams">
        {{ __('common.exams.cards.section_titles.ongoing') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.ongoing') }}</x-slot:empty_exams>
    </x-ui.exam-cards-list>
    <x-ui.exam-cards-list category="draft" :exams="$draftExams">
        {{ __('common.exams.cards.section_titles.draft') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.draft') }}</x-slot:empty_exams>
    </x-ui.exam-cards-list>
    <x-ui.exam-cards-list category="upcoming" :exams="$upcomingExams">
        {{ __('common.exams.cards.section_titles.upcoming') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.upcoming') }}</x-slot:empty_exams>
    </x-ui.exam-cards-list>
    <x-ui.exam-cards-list category="past" :exams="$pastExams">
        {{ __('common.exams.cards.section_titles.past') }}
        <x-slot:empty_exams>{{ __('common.exams.cards.empty_status.past') }}</x-slot:empty_exams>
    </x-ui.exam-cards-list>
</x-layout.layout>
