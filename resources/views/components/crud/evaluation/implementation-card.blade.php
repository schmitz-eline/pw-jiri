@props([
    'idx',
    'implementation',
    'percentage' => 0
])

@php
    $assignment = $implementation->assignment;
    $project = $assignment->project;
    $field = "form.implementations.$implementation->id.is_exempt";

    $has_errors = collect($errors->keys())->contains(
    fn($key) =>
        str_starts_with(
            $key,
            "form.implementations.$implementation->id."
        )
);
@endphp

<section
    class="bg-white shadow-[2px_2px_4px_rgba(45,38,35,0.25)] border-pale-oak border-2 rounded-lg flex flex-col gap-10"
    x-data="{
        open: @js($has_errors),
        expand: @js(__('common.actions.expand_acc')),
        collapse: @js(__('common.actions.collapse_acc'))
    }"
    x-effect="
        if (@js($has_errors)) {
            open = true;
        }
    "
>
    <div class="grid grid-cols-[auto_1fr] items-center">
        <div class="flex items-center gap-5 text-xl font-semibold leading-none">
            <button
                type="button"
                class="flex items-center gap-3 py-4 pl-4 cursor-pointer"
                :aria-label="open ? collapse : expand"
                :title="open ? collapse : expand"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="implementation-{{ $implementation->id }}-content"
            >
                <span class="flex items-center justify-center text-ash-brown bg-linen rounded-full w-8 min-h-8">
                    {{ $idx+1 }}
                </span>

                <h3 class="text-shadow-grey">
                    {{ $project->name }} ({{ number_format($percentage) }} %)
                </h3>
            </button>

            <label class="flex items-center gap-2 cursor-pointer text-ash-brown leading-none">
                {{ __('common.evaluation.exempt') }}
                <input
                    type="checkbox"
                    wire:model.live="{{ $field }}"
                    class="cursor-pointer w-5 h-5 rounded-lg border-2 border-ash-brown form-checkbox focus:ring-ash-brown text-ash-brown"
                >
            </label>
        </div>

        <button
            type="button"
            class="flex items-center justify-end cursor-pointer py-4 pr-4 min-h-full"
            :aria-label="open ? collapse : expand"
            :title="open ? collapse : expand"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="implementation-{{ $implementation->id }}-content"
        >
            <div
                class="origin-center transition-transform duration-200"
                :class="{ 'rotate-180': open }"
            >
                <x-icons.down width="20" height="12" color="var(--color-ash-brown)"/>
            </div>
        </button>
    </div>

    <section
        id="implementation-{{ $implementation->id }}-content"
        class="flex flex-col gap-10 px-4 pb-4"
        x-show="open"
        x-collapse.duration.250ms
        x-cloak
    >
        @if(data_get($this->form->implementations, "$implementation->id.is_exempt"))
            <span class="text-ash-brown text-[14px] leading-none uppercase px-2 py-1 rounded-full w-fit bg-linen">
                {{ __('common.evaluation.exempted') }}
            </span>
        @else
            <div class="flex flex-col gap-5">
                <h4 class="text-xl text-ash-brown font-semibold leading-none">
                    {{ __('common.exams.requirements.requirements') }} ({{ $assignment->requirements->count() }})
                </h4>

                <ol class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,340px),1fr))] gap-5">
                    @foreach($assignment->requirements as $index => $requirement)
                        <li wire:key="requirement-{{ $implementation->id }}-{{ $requirement->id }}">
                            <x-crud.evaluation.requirement-card
                                :idx="$index"
                                :requirement="$requirement"
                                :implementation="$implementation"
                            />
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="flex flex-col gap-5">
                <h4
                    class="text-xl text-ash-brown font-semibold leading-none"
                    id="score-{{ $implementation->id }}-title"
                >
                    {{ __('common.evaluation.score.title') }}
                </h4>

                <x-crud.evaluation.score-card :implementation="$implementation"/>
            </div>
        @endif
    </section>
</section>
