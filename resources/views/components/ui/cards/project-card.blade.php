@props(['project'])

<div class="relative h-full projects__card">
    <a
        href="{{ route('projects.edit', $project) }}"
        wire:navigate
        title="{{ __('common.projects.cards.link_title', ['project_name' => $project->name]) }}"
        aria-label="{{ __('common.projects.cards.link_title', ['project_name' => $project->name]) }}"
        class="absolute inset-0 z-0"
    ></a>

    <article>
        <h2 class="projects__card__title">{{ $project->name }}</h2>
        <div class="projects__card__details">
            @if(!is_null($project->desc))
                <p class="projects__card__desc {{ $project->resources->isEmpty() ? 'line-clamp-5' : 'line-clamp-3' }}">
                    {{ $project->desc }}
                </p>
            @endif
            @if($project->resources->isNotEmpty())
                <ul class="projects__card__resources">
                    @foreach($project->resources as $resource)
                        <li>
                            <a
                                href="{{ $resource->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="{{ __('common.resources.url_link_title') }}"
                                aria-label="{{ __('common.resources.url_link_title') }}"
                            >
                                @if($resource['type'] === 'link')
                                    <x-icons.link width="16" height="16" color="var(--color-ash-brown)"/>
                                @elseif($resource['type'] === 'file')
                                    <x-icons.project width="16" height="16" color="var(--color-ash-brown)"/>
                                @endif
                                {{ $resource->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
            <p class="flex items-center gap-3">
                <x-icons.date width="16" height="16" color="var(--color-ash-brown)"/>
                {{ $project->exams_count }} {{ mb_strtolower(trans_choice('common.projects.cards.exams_count', $project->exams_count), 'UTF-8') }}
            </p>
        </div>
    </article>
</div>
