<main class="app__main-content relative">
    <h1 class="primary-title">{{ __('common.exams.headings.create') }}</h1>

    <x-crud.form wire_submit="save">
        <div class="crud-field">
            <x-crud.input-w-label
                label="{{ __('common.form.labels.exam_name') }}"
                type="text"
                name="exam_name"
                id="exam-name"
                placeholder="{{ __('common.form.placeholders.exam_name') }}"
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
                    name="exam_date"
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
                    name="start_time"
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
                    name="end_time"
                    id="end-time"
                    wire:model="form.end_time"
                />
                @error('form.end_time')
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <x-form.submit-btn class="btn--default self-end mt-auto">
            {{ __('common.actions.save') }}
        </x-form.submit-btn>
    </x-crud.form>

    <x-ui.back-link href="{{ route('exams.index') }}">
        {{ __('common.actions.back_to_exams') }}
    </x-ui.back-link>
</main>
