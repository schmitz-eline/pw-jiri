<x-layout.layout page_title="{{ __('common.projects.page_title') }}" layout="app">
    <h1 class="primary-title">{{ __('common.projects.page_title') }}</h1>
    @if($projects->isNotEmpty())
        @foreach($projects as $project)
            <p>{{ $project->name }}</p>
        @endforeach
    @else
        <p>Aucun projet à afficher</p>
    @endif
</x-layout.layout>
