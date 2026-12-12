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

    $role = $participant_role === 'student' ? __('common.exams.participants.students') : __('common.exams.participants.evaluators');
@endphp

<section
    class="participant-picker__section"
    x-data="{
        currentIndex: 0,
        isOpen: false,
        focusResult() {
            const buttons = this.$refs.results?.querySelectorAll('.search-result');
            buttons?.[this.currentIndex]?.focus();
        }
    }"
    @keydown.arrow-down.prevent="
        currentIndex = Math.min(
            currentIndex + 1,
            {{ max($available_contacts->count() - 1, 0) }}
        );
        focusResult();
    "
    @keydown.arrow-up.prevent="
        currentIndex = Math.max(
            currentIndex - 1,
            0
        );
        focusResult();
    "
    @keydown.escape.window="
        currentIndex = 0;
        isOpen = false;
        $nextTick(() => {
            $refs.search.focus();
        });
    "
>
    <div class="flex gap-10">
        <h2 class="secondary-title">
            {{ $section_title }}
            ({{ $participant_role === 'student' ? count($selected_contacts) : count($selected_contacts)+1 }})
        </h2>

        <div
            class="participant-picker__search"
            @click.outside="
                currentIndex = 0;
                isOpen = false;
            "
        >
            <div class="participant-picker__search-field">
                <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
                <input
                    type="search"
                    id="{{ $id }}"
                    class="bg-white"
                    wire:model.live.debounce.300ms="{{ $search_model }}"
                    placeholder="{{ __('common.form.placeholders.search_participant') }}"
                    x-ref="search"
                    @input="
                        currentIndex = 0;
                        isOpen = true;
                    "
                    @keydown.enter.prevent="
                        const buttons = $refs.results?.querySelectorAll('.search-result');
                        buttons?.[currentIndex]?.click();
                    "
                    @keydown.escape.prevent="{
                        currentIndex = 0;
                        isOpen = false;
                    }"
                />
                <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
            </div>

            @if(strlen(trim($this->{$search_model})) >= 2)
                @if($available_contacts->isNotEmpty())
                    <ul
                        class="participant-picker__search-results"
                        x-ref="results"
                        x-show="isOpen"
                    >
                        @foreach($available_contacts as $index => $contact)
                            <li>
                                <button
                                    type="button"
                                    wire:click="{{ $add_method }}('{{ $contact->id }}')"
                                    aria-label="{{ __('common.exams.actions.add_participant', ['full_name' => strtoupper($contact['last_name']) . ' ' . $contact['first_name'], 'role' => mb_strtolower($role)]) }}"
                                    title="{{ __('common.exams.actions.add_participant', ['full_name' => strtoupper($contact['last_name']) . ' ' . $contact['first_name'], 'role' => mb_strtolower($role)]) }}"
                                    class="search-result"
                                    :class="{
                                        'search-result--active': currentIndex === {{ $index }}
                                    }"
                                    @mouseenter="currentIndex = {{ $index }}"
                                >
                                    {{ strtoupper($contact->last_name) }} {{ $contact->first_name }}
                                    <x-icons.add-circle width="24" height="24" color="var(--color-feedback)"/>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div
                        class="participant-picker__search-empty"
                        x-show="isOpen"
                    >
                        <p class="participant-picker__search-empty-text">
                            {{ __('common.exams.participants.empty_text') }}
                        </p>
                        <button
                            type="button"
                            class="btn btn--default"
                            @click="$dispatch('open-contact-drawer')"
                        >
                            {{ __('common.exams.actions.create_contact') }}
                        </button>
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if(!empty($selected_contacts))
        <ul class="participant-picker__list">
            @if($participant_role === 'evaluator')
                <li class="participant-picker__lead-teacher">
                    {{ strtoupper(auth()->user()->last_name) }} {{ auth()->user()->first_name }}
                    ({{ __('common.exams.participants.lead_teacher') }})
                </li>
            @endif
            @foreach($selected_contacts as $contact)
                <li class="participant-picker__card">
                    <a
                        {{-- TODO: Changer la route → pour les students, ne pas mettre le edit du contact mais la vue pour la participation de ce contact à cette épreuve --}}
                        href="{{ route('contacts.edit', $contact['id']) }}"
                        wire:navigate
                        title="{{ __('common.exams.actions.show_contact', ['full_name' => $contact['full_name']]) }}"
                        aria-label="{{ __('common.exams.actions.show_contact', ['full_name' => $contact['full_name']]) }}"
                    >
                        {{ $contact['full_name'] }}
                    </a>
                    <button
                        type="button"
                        wire:click="{{ $remove_method }}('{{ $contact['id'] }}')"
                        aria-label="{{ __('common.exams.actions.remove_contact', ['full_name' => $contact['full_name'], 'role' => mb_strtolower($role)]) }}"
                        title="{{ __('common.exams.actions.remove_contact', ['full_name' => $contact['full_name'], 'role' => mb_strtolower($role)]) }}"
                        class="cursor-pointer w-fit"
                    >
                        <x-icons.close width="20" height="20" color="var(--color-error)"/>
                    </button>
                </li>
            @endforeach
        </ul>
    @else
        @if($participant_role === 'evaluator')
            <ul class="participant-picker__list">
                <li class="participant-picker__lead-teacher">
                    {{ strtoupper(auth()->user()->last_name) }} {{ auth()->user()->first_name }}
                    ({{ __('common.exams.participants.lead_teacher') }})
                </li>
            </ul>
        @endif
    @endif
</section>
