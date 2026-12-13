@props(['exams', 'category'])

@if($exams->isNotEmpty())
    <section class="exams__section">
        <h2 class="secondary-title">{{ $slot }} ({{ $exams->count() }})</h2>
        <ol class="exams__list">
            @foreach($exams as $exam)
                <li>
                    <x-ui.cards.exam-card :exam="$exam" :category="$category"/>
                </li>
            @endforeach
        </ol>
    </section>
@else
    <p class="secondary-title">{{ __('common.exams.cards.empty_text', ['empty_exams' => $empty_exams]) }}</p>
@endif
