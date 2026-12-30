@php use App\Enums\ExamStatus; @endphp

<main class="app__main-content relative">
    <div class="grid grid-cols-[auto_1fr] gap-10">
        <h1 class="primary-title">{{ $exam->name }}</h1>

        <div class="flex flex-col gap-3">
            @if($exam->status === ExamStatus::Draft)
                <x-ui.lifecycle-action
                    message="{{ __('common.modal_messages.complete_preparation') }}"
                    action="completePreparation"
                    label="{{ __('common.actions.complete_preparation') }}"
                />
            @endif
            @error('lifecycle')
            <p class="field__error self-end">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <x-crud.exam.exam-form action="edit" :form="$form"/>

    <x-ui.drawer
        event="open-contact-drawer"
        drawer_title="{{ __('common.exams.actions.create_contact') }}"
    >
        <x-crud.exam.drawer-contact-form/>
    </x-ui.drawer>

    <x-ui.drawer
        event="open-project-drawer"
        drawer_title="{{ __('common.exams.actions.create_project') }}"
    >
        <x-crud.exam.drawer-project-form/>
    </x-ui.drawer>

    <x-ui.back-link href="{{ route('exams.index') }}">
        {{ __('common.actions.back_to_exams') }}
    </x-ui.back-link>
</main>
