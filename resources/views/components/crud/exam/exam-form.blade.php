@props(['action', 'form'])

@php
    use App\Enums\ExamStatus;

    $status = $form->exam->status;

    $can_edit_config = $action === 'create'
        || in_array($status, [
            ExamStatus::Draft,
            ExamStatus::Upcoming
        ], true);

    $can_edit_participants = $can_edit_config
        || $status === ExamStatus::Ongoing;

    $can_remove_participants = $can_edit_config;
@endphp

<x-crud.form wire_submit="save">
    @if($can_edit_config)
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.exam_name') }}"
                type="text"
                id="exam-name"
                placeholder="{{ $action === 'create' ? __('common.form.placeholders.exam_name') : ''}}"
                wire:model="form.exam_name"
            />
            @error('form.exam_name')
            <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-3 gap-5">
            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.exam_date') }}"
                    type="date"
                    id="exam-date"
                    wire:model="form.exam_date"
                />
                @error('form.exam_date')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.start_time') }}"
                    type="time"
                    id="start-time"
                    wire:model="form.start_time"
                />
                @error('form.start_time')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.end_time') }}"
                    type="time"
                    id="end-time"
                    wire:model="form.end_time"
                />
                @error('form.end_time')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    @else
        <x-crud.exam.readonly-fields
            :name="$this->exam->name"
            :date="$this->exam->date->translatedFormat('j F Y')"
            :time="$this->exam->start_time->format('H\hi') . ' - ' . $this->exam->end_time->format('H\hi')"
        />
    @endif

    <div class="flex flex-col gap-3">
        <x-crud.exam.participant-picker
            section_title="{{ trans_choice('common.exams.participants.student', count($form->students)) }}"
            :selected_contacts="$form->students"
            label="{{ __('common.form.labels.search_contact') }}"
            participant_role="student"
            :can_add="$can_edit_participants"
            :can_remove="$can_remove_participants"
            :can_remove_new="$form->exam?->status === ExamStatus::Ongoing"
        />
        @error('form.students')
        <p class="field__error">{{ $message }}</p>
        @enderror
    </div>

    <x-crud.exam.participant-picker
        section_title="{{ trans_choice('common.exams.participants.evaluator', count($form->evaluators) + 1) }}"
        :selected_contacts="$form->evaluators"
        label="{{ __('common.form.labels.search_contact') }}"
        participant_role="evaluator"
        :can_add="$can_edit_participants"
        :can_remove="$can_remove_participants"
        :can_remove_new="$form->exam?->status === ExamStatus::Ongoing"
    />

    <div class="flex flex-col gap-3 mb-10">
        <x-crud.exam.assignment-picker
            section_title="{{ trans_choice('common.exams.assignments.assignment', count($form->assignments)) }}"
            :selected_projects="$form->assignments"
            label="{{ __('common.form.labels.search_project') }}"
            :can_edit="$can_edit_config"
        />
        @error('form.assignments')
        <p class="field__error">{{ $message }}</p>
        @enderror
    </div>

    @if($action === 'create')
        <x-form.submit-btn class="btn--default self-end mt-auto">
            {{ __('common.actions.save') }}
        </x-form.submit-btn>
    @else
        <div class="flex gap-5 items-center self-end w-fit mt-auto">
            @if($can_edit_config || $can_edit_participants)
                <x-form.submit-btn class="btn--default border-2 border-ash-brown">
                    {{ __('common.actions.save_changes') }}
                </x-form.submit-btn>
            @endif

            <x-ui.delete-btn-w-confirm-modal
                message="{{ __('common.modal_messages.delete_exam') }}"
                action="delete"
            />
        </div>
    @endif
</x-crud.form>
