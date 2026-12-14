@props(['projects'])

@if($projects->isNotEmpty())
    <ol class="projects__list">
        @foreach($projects as $project)
            <li>
                <x-ui.cards.project-card :project="$project"/>
            </li>
        @endforeach
    </ol>
@else
    <p class="secondary-title">{{ __('common.projects.cards.empty_text') }}</p>
@endif
