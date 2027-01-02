@props([
    'section_title',
    'selected_contacts',
    'label',
    'participant_role',
    'can_add' => true,
    'can_remove' => true,
    'can_remove_new' => false
])

@php
    $id = 'search-' . $participant_role;
    $search_model = $participant_role . 's_search';

    $available_contacts = $participant_role === 'student' ? $this->availableStudents : $this->availableEvaluators;

    $add_method = $participant_role === 'student' ? 'addStudent' : 'addEvaluator';
    $remove_method = $participant_role === 'student' ? 'removeStudent' : 'removeEvaluator';

    $role = $participant_role === 'student' ? __(mb_strtolower(trans_choice('common.exams.participants.student', 2), 'UTF-8')) : __(mb_strtolower(trans_choice('common.exams.participants.evaluator', 2), 'UTF-8'));
@endphp

<section
    class="participant-picker__section"
    x-data="{
        highlightedIndex: null,
        open: false,
        focusResult() {
            const buttons = this.$refs.results?.querySelectorAll('.search-result');
            buttons?.[this.highlightedIndex]?.focus();
        }
    }"
    @keydown.arrow-down.prevent="
        highlightedIndex = highlightedIndex === null
            ? 0
            : Math.min(
                highlightedIndex + 1,
                {{ max($available_contacts->count() - 1, 0) }}
            );
        focusResult();
    "
    @keydown.arrow-up.prevent="
        highlightedIndex = highlightedIndex === null
            ? 0
            : Math.max(
                highlightedIndex - 1,
                0
            );
        focusResult();
    "
    @keydown.escape.window="
        highlightedIndex = null;
        open = false;
        $nextTick(() => {
            $refs.search.focus();
        });
    "
>
    <div class="grid grid-cols-[auto_1fr] gap-x-10 gap-y-5 items-center">
        <h2 class="secondary-title" aria-live="polite">
            {{ $section_title }}
            ({{ $participant_role === 'student' ? count($selected_contacts) : count($selected_contacts)+1 }})
        </h2>

        @if($can_add)
            <div
                class="participant-picker__search"
                @click.outside="
                    highlightedIndex = null;
                    open = false;
                "
            >
                <div class="relative">
                    <div class="participant-picker__search-field">
                        <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
                        <input
                            type="search"
                            id="{{ $id }}"
                            class="bg-white"
                            placeholder="{{ __('common.form.placeholders.search_contact') }}"
                            wire:model.live.debounce.300ms="{{ $search_model }}"
                            enterkeyhint="search"
                            role="combobox"
                            autocomplete="off"
                            aria-autocomplete="list"
                            aria-haspopup="listbox"
                            :aria-expanded="open"
                            aria-controls="{{ $id }}-results"
                            x-ref="search"
                            @input="
                                highlightedIndex = null;
                                open = true;
                            "
                            @keydown.enter.prevent="
                                const buttons = $refs.results?.querySelectorAll('.search-result');
                                buttons?.[highlightedIndex]?.click();
                            "
                            @keydown.escape.prevent="
                                highlightedIndex = null;
                                open = false;
                            "
                        />
                        <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
                    </div>

                    @if(strlen(trim($this->{$search_model})) >= 2 && $available_contacts->isNotEmpty())
                        <ul
                            class="participant-picker__search-results"
                            id="{{ $id }}-results"
                            role="listbox"
                            x-ref="results"
                            x-show="open"
                        >
                            @foreach($available_contacts as $index => $contact)
                                <li role="option">
                                    <button
                                        type="button"
                                        wire:click="{{ $add_method }}('{{ $contact->id }}')"
                                        aria-label="{{ __('common.exams.actions.add_participant', ['full_name' => mb_strtoupper($contact['last_name'], 'UTF-8') . ' ' . $contact['first_name'], 'role' => mb_strtolower($role, 'UTF-8')]) }}"
                                        title="{{ __('common.exams.actions.add_participant', ['full_name' => mb_strtoupper($contact['last_name'], 'UTF-8') . ' ' . $contact['first_name'], 'role' => mb_strtolower($role, 'UTF-8')]) }}"
                                        class="search-result"
                                        :class="{
                                            'search-result--active': highlightedIndex === {{ $index }}
                                        }"
                                        :tabindex="highlightedIndex === {{ $index }} ? 0 : -1"
                                        :aria-selected="highlightedIndex === {{ $index }}"
                                        @mouseenter="highlightedIndex = {{ $index }}"
                                    >
                                        {{ mb_strtoupper($contact->last_name, 'UTF-8') }} {{ $contact->first_name }}
                                        <x-icons.add-circle width="24" height="24" color="var(--color-feedback)"/>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if(strlen(trim($this->{$search_model})) >= 2 && $available_contacts->isEmpty())
                    <div
                        class="participant-picker__search-empty"
                        x-show="open"
                    >
                        <p class="participant-picker__search-empty-text">
                            {{ __('common.exams.participants.empty_text') }}
                        </p>
                        <button
                            type="button"
                            class="btn btn--default"
                            @click="
                                $wire.openContactDrawer(
                                    '{{ $participant_role }}',
                                    @js($this->{$search_model})
                                );
                                $dispatch(
                                    'open-contact-drawer',
                                    { role: '{{ $participant_role }}' }
                                );
                            "
                        >
                            {{ __('common.exams.actions.create_contact') }}
                        </button>
                    </div>

                    <div class="sr-only" aria-live="polite" aria-atomic="true">
                        {{ $available_contacts->count() }} {{ __('common.exams.aria_results') }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if(!empty($selected_contacts))
        <ul class="participant-picker__list">
            @if($participant_role === 'evaluator')
                <li class="participant-picker__lead-teacher">
                    {{ mb_strtoupper(auth()->user()->last_name, 'UTF-8') }} {{ auth()->user()->first_name }}
                    ({{ __('common.exams.participants.lead_teacher') }})
                </li>
            @endif
            @foreach($selected_contacts as $contact)
                <li class="participant-picker__card">
                    @if($participant_role === 'student')
                        @if(!empty($this->form->exam) && !empty($contact['participation_id']))
                            <a
                                href="{{ route('evaluation.edit', ['exam' => $this->form->exam->id, 'participation' => $contact['participation_id']]) }}"
                                wire:navigate
                                title="{{ __('common.contacts.participation.show_participation', ['contact_name' => $contact['full_name'], 'exam_name' => $this->form->exam->name]) }}"
                                aria-label="{{ __('common.contacts.participation.show_participation', ['contact_name' => $contact['full_name'], 'exam_name' => $this->form->exam->name]) }}"
                            >
                                {{ $contact['full_name'] }}
                            </a>
                        @else
                            <span>{{ $contact['full_name'] }}</span>
                        @endif
                    @elseif($participant_role === 'evaluator')
                        {{-- TODO: bouton pour ouvrir un drawer pour mettre un commentaire éventuel de l’évaluateur pour l’examen --}}
                        <span>{{ $contact['full_name'] }}</span>
                    @endif

                    @if($can_remove || ($can_remove_new && empty($contact['participation_id'])))
                        <button
                            type="button"
                            wire:click="{{ $remove_method }}('{{ $contact['id'] }}')"
                            aria-label="{{ __('common.exams.actions.remove_contact', ['full_name' => $contact['full_name'], 'role' => $role]) }}"
                            title="{{ __('common.exams.actions.remove_contact', ['full_name' => $contact['full_name'], 'role' => $role]) }}"
                            class="cursor-pointer w-fit"
                        >
                            <x-icons.close width="20" height="20" color="var(--color-error)"/>
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        @if($participant_role === 'evaluator')
            <ul class="participant-picker__list">
                <li class="participant-picker__lead-teacher">
                    {{ mb_strtoupper(auth()->user()->last_name, 'UTF-8') }} {{ auth()->user()->first_name }}
                    ({{ __('common.exams.participants.lead_teacher') }})
                </li>
            </ul>
        @endif
    @endif
</section>
