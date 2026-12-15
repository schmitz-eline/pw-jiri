<main class="app__main-content relative">
    <h1 class="primary-title">{{ $project->name }}</h1>

    <x-crud.project.project-form action="edit" :form="$form"/>

    <section class="mb-20 -mt-10 exams__section">
        @if($project->exams->isNotEmpty())
            <h2 class="secondary-title">
                {{ __('common.projects.assignment.section_title') }} ({{ $project->exams->count() }})
            </h2>
            <ul class="exams__list">
                @foreach($project->exams as $exam)
                    <li>
                        <a
                            {{-- TODO: route qui pointe vers le devoir à réaliser pour cette épreuve --}}
                            href="#"
                            wire:navigate
                            title="{{ __('common.projects.assignment.show_assignment', ['project_name' => $project->name, 'exam_name' => $exam->name ]) }}"
                            aria-label="{{ __('common.projects.assignment.show_assignment', ['project_name' => $project->name, 'exam_name' => $exam->name ]) }}"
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
                                </div>
                            </article>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <h2 class="secondary-title">
                {{ __('common.projects.assignment.no_assignment') }}
            </h2>
        @endif
    </section>

    <x-ui.back-link href="{{ route('projects.index') }}">
        {{ __('common.actions.back_to_projects') }}
    </x-ui.back-link>
</main>
