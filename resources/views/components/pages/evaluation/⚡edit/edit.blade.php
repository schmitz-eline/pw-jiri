@php use App\Services\AssignmentWeights; @endphp

<main class="app__main-content">
    <h1 class="primary-title">
        {{ __('common.evaluation.page_title') }}
    </h1>

    <header class="flex gap-10 text-ash-brown text-xl font-semibold">
        <x-ui.contact-photo :contact="$participation->contact"/>
        <section class="flex flex-col gap-5">
            <h2 class="text-shadow-grey text-[28px] font-black">
                {{ mb_strtoupper($participation->contact->last_name, 'UTF-8') }} {{ $participation->contact->first_name }}
            </h2>
            <a
                href="{{ route('contacts.edit', $participation->contact) }}"
                wire:navigate
                class="underline w-fit"
            >
                {{ __('common.evaluation.show_contact') }}
            </a>
        </section>

        <section class="flex flex-col gap-5">
            <h2 class="text-shadow-grey text-[28px] font-black">
                {{ $exam->name }}
            </h2>
            <p class="flex items-center gap-3">
                <x-icons.date width="16" height="16" color="var(--color-ash-brown)"/>
                <span>{{ $exam->date->translatedFormat('j F Y') }}</span>
            </p>
            <p class="flex items-center gap-3">
                <x-icons.time width="16" height="16" color="var(--color-ash-brown)"/>
                <span>{{ $exam->start_time->format('H\hi') }} - {{ $exam->end_time->format('H\hi') }}</span>
            </p>
            <a
                href="{{ route('exams.edit', $exam) }}"
                wire:navigate
                class="underline w-fit"
            >
                {{ __('common.evaluation.show_exam') }}
            </a>
        </section>
    </header>

    <x-crud.form wire_submit="save">
        <section class="flex flex-col gap-5">
            <div class="flex items-center justify-between">
                <h2 class="secondary-title">
                    {{ trans_choice('common.exams.assignments.assignment', count($participation->implementations)) }}
                    ({{ $participation->implementations->count() }})
                </h2>

                @if($this->form->hasActiveImplementations())
                    <label
                        class="flex items-center gap-2 cursor-pointer text-ash-brown text-xl font-semibold leading-none w-fit">
                        {{ __('common.evaluation.score.do_not_evaluate_student') }}
                        <input
                            type="checkbox"
                            @checked($this->form->allNotEvaluated())
                            wire:change="markAllAsNotEvaluated($event.target.checked)"
                            class="cursor-pointer w-5 h-5 rounded-lg border-2 border-ash-brown form-checkbox focus:ring-ash-brown text-ash-brown"
                        >
                    </label>
                @endif
            </div>

            <ul class="flex flex-col gap-5">
                @php
                    $percentages = AssignmentWeights::percentages(
                        $exam->assignments
                    );
                @endphp
                @foreach(
                    $participation->implementations
                        ->sortBy(fn($implementation) => $implementation->assignment->position)
                        ->values()
                    as $index => $implementation
                )
                    <li wire:key="implementation-{{ $implementation['id'] }}">
                        <x-crud.evaluation.implementation-card
                            :idx="$index"
                            :implementation="$implementation"
                            :percentage="$percentages[$implementation->assignment_id] ?? 0"
                        />
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="flex flex-col gap-5 mt-10">
            <h2
                class="secondary-title"
                id="impression-{{ $participation->id }}-title"
            >
                {{ __('common.evaluation.impression.title') }}
            </h2>

            @if(!$this->form->hasActiveImplementations())
                <span
                    class="text-ash-brown text-[14px] leading-none uppercase px-2 py-1 rounded-full w-fit bg-pale-oak">
                    {{ __('common.evaluation.impression.all_exempt') }}
                </span>
            @elseif($this->form->allNotEvaluated())
                <span
                    class="text-ash-brown text-[14px] leading-none uppercase px-2 py-1 rounded-full w-fit bg-pale-oak">
                    {{ __('common.evaluation.impression.all_not_evaluated') }}
                </span>
            @else
                <x-crud.evaluation.impression-card
                    :participation="$participation"
                />
            @endif
        </section>

        <div class="flex flex-col gap-3 w-fit items-end self-end">
            @if(
                collect($errors->keys())->contains(
                    fn($key) => preg_match(
                        '/^form\.implementations\.[^.]+\.requirements\.[^.]+$/',
                        $key
                    )
                )
            )
                <p class="field__error">
                    {{ __('common.evaluation.completion.submissions_incomplete') }}
                </p>
            @endif

            @error('submissions')
            <p class="field__error">{{ $message }}</p>
            @enderror

            <p class="explain mt-10">
                @if(!$participation->submissions_validated_at)
                    {{ __('common.evaluation.explain.validate_submissions') }}
                @elseif(!$this->isEvaluationCompleted())
                    {{ __('common.evaluation.explain.complete_evaluation') }}
                @else
                    {{ __('common.evaluation.explain.completed') }}
                @endif
            </p>

            <div class="flex gap-5 items-center">
                @if(!$participation->submissions_validated_at)
                    <button
                        type="button"
                        class="btn btn--default border-2 border-ash-brown"
                        wire:click="validateSubmissions"
                    >
                        {{ __('common.actions.validate_submissions') }}
                    </button>
                @elseif(!$this->isEvaluationCompleted())
                    <button
                        type="button"
                        class="btn btn--default border-2 border-ash-brown"
                        wire:click="completeEvaluation"
                    >
                        {{ __('common.actions.complete_evaluation') }}
                    </button>
                @endif

                <x-form.submit-btn class="btn--secondary">
                    {{ __('common.actions.save_changes') }}
                </x-form.submit-btn>
            </div>
        </div>
    </x-crud.form>

    <section
        class="flex flex-col gap-5"
        wire:poll.visible.15s="refreshEvaluationProgress"
    >
        <h2 class="secondary-title" id="evaluation-progress-title">
            {{ __('common.evaluation.progress.title') }}
        </h2>
        <x-ui.evaluation-progress
            :participation="$participation"
            :progress="$evaluation_progress"
        />
    </section>
</main>
