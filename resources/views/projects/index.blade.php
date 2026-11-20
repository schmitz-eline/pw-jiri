<x-layout.layout page_title="{{ __('common.projects.page_title') }}" layout="app">
    @if($projects->isNotEmpty())
        @foreach($projects as $project)
            <p>{{ $project->name }}</p>
        @endforeach
    @else
        <p>Aucun projet à afficher</p>
    @endif
</x-layout.layout>
