<main class="app__main-content relative">
    <h1 class="primary-title">{{ __('common.exams.headings.create') }}</h1>

    <x-crud.exam.exam-form action="create" :form="$form"/>

    <x-ui.drawer
        event="open-contact-drawer"
        drawer_title="{{ __('common.exams.actions.create_contact') }}"
    >
        <x-crud.contact.drawer-contact-form/>
    </x-ui.drawer>

    <x-ui.drawer
        event="open-project-drawer"
        drawer_title="{{ __('common.exams.actions.create_project') }}"
    >
        <x-crud.project.drawer-project-form/>
    </x-ui.drawer>

    <x-ui.back-link href="{{ route('exams.index') }}">
        {{ __('common.actions.back_to_exams') }}
    </x-ui.back-link>
</main>
