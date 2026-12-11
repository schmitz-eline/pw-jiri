<main class="app__main-content relative">
    <h1 class="primary-title">{{ $exam->name }}</h1>

    <x-crud.form wire_submit="save">
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.exam_name') }}"
                type="text"
                id="exam-name"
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

        <div class="flex flex-col gap-10 mt-10">
            <x-crud.participant-picker
                :section_title="__('common.exams.students.section_title')"
                :selected_contacts="$form->students"
                label="{{ __('common.form.labels.search_contact') }}"
                participant_role="student"
            />

            <x-crud.participant-picker
                :section_title="__('common.exams.evaluators.section_title')"
                :selected_contacts="$form->evaluators"
                label="{{ __('common.form.labels.search_contact') }}"
                participant_role="evaluator"
            />
        </div>

        <div class="flex gap-5 items-center self-end w-fit mt-auto">
            <x-form.submit-btn class="btn--default border-2 border-ash-brown">
                {{ __('common.actions.save') }}
            </x-form.submit-btn>

            <x-crud.delete-btn
                message="{{ __('common.modal_messages.delete_exam') }}"
                action="delete"
            />
        </div>
    </x-crud.form>

    <x-ui.back-link href="{{ route('exams.index') }}">
        {{ __('common.actions.back_to_exams') }}
    </x-ui.back-link>
</main>
