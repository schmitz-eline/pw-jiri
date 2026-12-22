<main class="app__main-content">
    <div class="flex flex-col gap-10">
        <h1 class="primary-title">
            {{ __('common.evaluation.heading', ['contact_name' => mb_strtoupper($participation->contact->last_name, 'UTF-8') . ' ' . $participation->contact->first_name, 'exam_name' => $exam->name]) }}
        </h1>

        <div class="flex items-center gap-5">
            <a
                href="{{ route('contacts.edit', $participation->contact) }}"
                wire:navigate
                class="btn btn--default"
            >
                <x-icons.contacts width="16" height="14" color="var(--color-linen)"/>
                {{ __('common.evaluation.show_contact') }}
            </a>

            <a
                href="{{ route('exams.edit', $exam) }}"
                wire:navigate
                class="btn btn--default"
            >
                <x-icons.date width="16" height="16" color="var(--color-linen)"/>
                {{ __('common.evaluation.show_exam') }}
            </a>
        </div>
    </div>

    <section class="flex flex-col gap-5">
        <h2 class="secondary-title">
            {{ trans_choice('common.exams.assignments.assignment', count($participation->implementations)) }} ({{ $participation->implementations->count() }})
        </h2>

        <x-crud.form wire_submit="save">
            <ul class="flex flex-col gap-5">
                @foreach($participation->implementations as $index => $implementation)
                    <li wire:key="implementation-{{ $implementation['id'] }}">
                        <x-crud.evaluation.implementation-card
                            :idx="$index"
                            :implementation="$implementation"
                        />
                    </li>
                @endforeach
            </ul>

            <x-form.submit-btn class="btn--default self-end">
                {{ __('common.actions.save') }}
            </x-form.submit-btn>
        </x-crud.form>
    </section>
</main>
