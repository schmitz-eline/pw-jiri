@php use App\Models\Participation; @endphp

<main class="app__main-content relative">
    <h1 class="primary-title">{{ mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name }}</h1>

    <x-crud.contact.contact-form action="edit" :form="$form"/>

    <section class="mb-20 -mt-20 exams__section">
        @if($contact->exams->isNotEmpty())
            <h2 class="secondary-title">
                {{ __('common.contacts.participation.section_title') }} ({{ $contact->exams->count() }})
            </h2>
            <ul class="exams__list">
                @foreach($contact->exams as $exam)
                    @php
                        $is_student = $exam->pivot->role === Participation::ROLE_STUDENT;
                        $href = $is_student
                            ? route('participations.edit', ['exam' => $exam->id, 'participation' => $exam->pivot->id])
                            : route('exams.edit', $exam);
                        $aria_label = $is_student
                            ? __('common.contacts.participation.show_participation', ['contact_name' => mb_strtoupper($contact->last_name, 'UTF-8') . ' ' . $contact->first_name, 'exam_name' => $exam->name])
                            : __('common.exams.cards.link_title', ['exam_name' => $exam->name]);
                    @endphp
                    <li>
                        <a
                            href="{{ $href }}"
                            wire:navigate
                            title="{{ $aria_label }}"
                            aria-label="{{ $aria_label }}"
                            class="exams__card"
                        >
                            <article>
                                <h3 class="exams__card__title">
                                    {{ $exam->name }}
                                </h3>
                                <div class="exams__card__details">
                                    <p class="exams__card__date">
                                        <x-icons.date width="16" height="16" color="var(--color-ash-brown)"/>
                                        <span>{{ $exam->date->translatedFormat('j F Y') }}</span>
                                    </p>
                                    <p class="exams__card__time">
                                        <x-icons.time width="16" height="16" color="var(--color-ash-brown)"/>
                                        <span>{{ $exam->start_time->format('H\hi') }} - {{ $exam->end_time->format('H\hi') }}</span>
                                    </p>
                                    <span
                                        class="text-[14px] font-normal uppercase px-2 py-1 rounded-full w-fit bg-linen">
                                        {{ $is_student ? __('common.contacts.participation.student') : __('common.contacts.participation.evaluator') }}
                                    </span>
                                </div>
                            </article>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <h2 class="secondary-title">
                {{ __('common.contacts.participation.no_participation') }}
            </h2>
        @endif
    </section>

    <x-ui.back-link href="{{ route('contacts.index') }}">
        {{ __('common.actions.back_to_contacts') }}
    </x-ui.back-link>
</main>
