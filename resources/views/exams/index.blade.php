<x-layout.layout page_title="{{ __('common.exams.page_title') }}" layout="app">
    @if($exams->isNotEmpty())
        @foreach($exams as $exam)
            <p>{{ $exam->name }}, {{ $exam->date->translatedFormat('j F Y') }}, {{ $exam->start_time->format('H\hi') }} - {{ $exam->end_time->format('H\hi') }}</p>
        @endforeach
    @else
        <p>Aucune épreuve à afficher</p>
    @endif
</x-layout.layout>
