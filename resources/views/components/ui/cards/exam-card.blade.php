@props(['exam', 'category'])

<a
    href="{{ route('exams.edit', $exam) }}"
    wire:navigate
    title="{{ __('common.exams.cards.link_title', ['exam_name' => $exam->name]) }}"
    aria-label="{{ __('common.exams.cards.link_title', ['exam_name' => $exam->name]) }}"
>
    <article class="exams__card">
        <h3 class="exams__card__title">{{ $exam->name }}</h3>
        <div class="exams__card__details">
            <p class="exams__card__date">
                <x-icons.date width="16" height="16" color="var(--color-ash-brown)"></x-icons.date>
                <span>{{ $exam->date->translatedFormat('j F Y') }}</span>
            </p>
            <p class="exams__card__time">
                <x-icons.time width="16" height="16" color="var(--color-ash-brown)"></x-icons.time>
                <span>{{ $exam->start_time->format('H\hi') }} - {{ $exam->end_time->format('H\hi') }}</span>
            </p>
            <span class="exams__card__status exam-status--{{ $category }}">
                {{ __('common.exams.cards.badges.' . $category) }}
            </span>
        </div>
    </article>
</a>
