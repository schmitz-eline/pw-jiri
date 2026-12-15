@props(['exam', 'category'])

@php
    $students_count = $exam->students_count;
    $evaluators_count = $exam->evaluators_count + 1;
    $assignments_count = $exam->assignments_count;
@endphp

<a
    href="{{ route('exams.edit', $exam) }}"
    wire:navigate
    title="{{ __('common.exams.cards.link_title', ['exam_name' => $exam->name]) }}"
    aria-label="{{ __('common.exams.cards.link_title', ['exam_name' => $exam->name]) }}"
    class="exams__card"
>
    <article>
        <h3 class="exams__card__title">{{ $exam->name }}</h3>
        <div class="exams__card__details">
            <p class="exams__card__date">
                <x-icons.date width="16" height="16" color="var(--color-ash-brown)"/>
                <span>{{ $exam->date->translatedFormat('j F Y') }}</span>
            </p>

            <p class="exams__card__time">
                <x-icons.time width="16" height="16" color="var(--color-ash-brown)"/>
                <span>{{ $exam->start_time->format('H\hi') }} - {{ $exam->end_time->format('H\hi') }}</span>
            </p>

            <p class="exams__card__participants">
                <x-icons.contacts width="16" height="16" color="var(--color-ash-brown)"/>
                <span>
                    {{ $students_count }} {{ mb_strtolower(trans_choice('common.exams.participants.student', $students_count), 'UTF-8') }}, {{ $evaluators_count }} {{ mb_strtolower(trans_choice('common.exams.participants.evaluator', $evaluators_count), 'UTF-8') }}
                </span>
            </p>

            <p class="exams__card__assignments">
                <x-icons.project width="16" height="16" color="var(--color-ash-brown)"/>
                <span>{{ $assignments_count }} {{ mb_strtolower(trans_choice('common.exams.assignments.assignment', $assignments_count), 'UTF-8') }}</span>
            </p>

            <span class="exams__card__status exam-status--{{ $category }}">
                {{ __('common.exams.cards.badges.' . $category) }}
            </span>
        </div>
    </article>
</a>
