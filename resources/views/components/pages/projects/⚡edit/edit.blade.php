<main class="app__main-content relative">
    <h1 class="primary-title">{{ $project->name }}</h1>

    <x-crud.project.project-form action="edit" :form="$form"/>

    <x-ui.back-link href="{{ route('projects.index') }}">
        {{ __('common.actions.back_to_projects') }}
    </x-ui.back-link>
</main>
