@props([
    'section_title',
    'selected_contacts',
    'label',
    'participant_role',
])

@php
    $id = 'search-' . $participant_role;
    $search_model = $participant_role . 's_search';

    $available_contacts = $participant_role === 'student' ? $this->availableStudents : $this->availableEvaluators;

    $add_method = $participant_role === 'student' ? 'addStudent' : 'addEvaluator';
    $remove_method = $participant_role === 'student' ? 'removeStudent' : 'removeEvaluator';
@endphp

<section class="{{ $participant_role }}s__section">
    <div class="flex items-center gap-10">
        <h2 class="secondary-title">
            {{ $section_title }} ({{ count($selected_contacts) }})
        </h2>

        <div class="search-participant">
            <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
            <input
                type="search"
                id="{{ $id }}"
                wire:model.live.debounce.300ms="{{ $search_model }}"
                placeholder="{{ __('common.form.placeholders.search_participant') }}"
            />
            <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
        </div>
    </div>

    @if(strlen(trim($this->{$search_model})) >= 2)
        @if($available_contacts->isNotEmpty())
            <ul class="{{ $participant_role }}s__search-results">
                @foreach($available_contacts as $contact)
                    <li>
                        <button
                            type="button"
                            wire:click="{{ $add_method }}('{{ $contact->id }}')"
                            class="search-result"
                        >
                            {{ strtoupper($contact->last_name) }} {{ $contact->first_name }}
                        </button>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="{{ $participant_role }}s__empty-search">
                <p>
                    {{ $participant_role === 'student' ? __('common.exams.students.empty_search_text') : __('common.exams.evaluators.empty_search_text') }}
                </p>
                <button
                    type="button"
                    class="btn btn--default"
                    @click="$dispatch('open-contact-drawer')"
                >
                    {{ __('common.exams.create_contact') }}
                </button>
            </div>
        @endif
    @endif

    @if(!empty($selected_contacts))
        <ul class="{{ $participant_role }}s__list">
            @foreach($selected_contacts as $contact)
                <li class="{{ $participant_role }}__card">
                    <a href="{{ route('contacts.edit', $contact['id']) }}">
                        {{ $contact['full_name'] }}
                    </a>
                    <button
                        type="button"
                        wire:click="{{ $remove_method }}('{{ $contact['id'] }}')"
                        aria-label="{{ __('common.actions.remove_contact') }}"
                        title="{{ __('common.actions.remove_contact') }}"
                        class="cursor-pointer w-fit"
                    >
                        <x-icons.close width="24" height="24" color="var(--color-error)"/>
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</section>
