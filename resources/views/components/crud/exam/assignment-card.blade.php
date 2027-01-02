@props([
    'idx',
    'assignment',
    'percentage' => 0,
    'can_edit' => true
])

@php
    $has_errors = collect($errors->keys())->contains(
        fn($key) => str_starts_with(
            $key,
            "form.assignments.$idx."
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
>
    <div class="flex items-center pr-4">
        <button
            type="button"
            class="flex items-center w-full gap-3 cursor-pointer p-4"
            :aria-label="open ? collapse : expand"
            :title="open ? collapse : expand"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="assignment-{{ $assignment['id'] }}-content"
        >
            <span
                class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-linen rounded-full w-8 min-h-8">
                {{ $idx+1 }}
            </span>

            <h3 class="text-xl text-shadow-grey font-semibold leading-none">
                {{ $assignment['name'] }}
            </h3>

            <div
                class="origin-center transition-transform duration-200"
                :class="{ 'rotate-180': open }"
            >
                <x-icons.down width="20" height="12" color="var(--color-ash-brown)"/>
            </div>
        </button>

        @if($can_edit)
            <div class="flex items-center gap-3 mr-10 text-shadow-grey text-xl font-semibold">
                <span>{{ __('common.form.labels.coefficient') }} *</span>
                <x-crud.coeff-input
                    id="assignment-{{ $assignment['id'] }}-coefficient"
                    :label="__('common.form.labels.coeff_of', ['assignment_name' => $assignment['name']])"
                    model="form.assignments.{{ $idx }}.coefficient"
                />
                <span class="text-ash-brown">{{ number_format($percentage) }} %</span>
            </div>
            <button
                type="button"
                wire:click="removeProject('{{ $assignment['id'] }}')"
                aria-label="{{ __('common.exams.actions.remove_project', ['name' => $assignment['name']]) }}"
                title="{{ __('common.exams.actions.remove_project', ['name' => $assignment['name']]) }}"
                class="cursor-pointer"
            >
                <x-icons.close width="24" height="24" color="var(--color-error)"/>
            </button>
        @else
            <p class="text-shadow-grey text-xl font-semibold shrink-0">
                {{ __('common.form.labels.coefficient') }} {{ $assignment['coefficient'] }} <span class="text-ash-brown">({{ number_format($percentage) }} %)</span>
            </p>
        @endif
    </div>

    <section
        id="assignment-{{ $assignment['id'] }}-content"
        class="flex flex-col gap-5 px-4 pb-4"
        x-show="open"
        x-collapse.duration.250ms
        x-cloak
    >
        <div class="flex gap-10 items-center">
            <h4 class="text-xl text-ash-brown font-semibold leading-none">
                {{ __('common.exams.requirements.requirements') }} ({{ count($assignment['requirements'] ?? []) }})
            </h4>

            @if($can_edit)
                <x-ui.add-btn wire:click="addRequirement({{ $idx }})">
                    {{ __('common.exams.actions.add_requirement') }}
                </x-ui.add-btn>
            @endif
        </div>

        @if(!empty($assignment['requirements']))
            <ol @if($can_edit) class="flex flex-col gap-5" @else class="grid grid-cols-2 gap-5" @endif>
                @foreach($assignment['requirements'] as $requirement_index => $requirement)
                    <li wire:key="requirement-{{ $assignment['id'] }}-{{ $requirement['id'] }}">
                        <x-crud.exam.requirement-card
                            :assignment_index="$idx"
                            :requirement_index="$requirement_index"
                            :requirement="$requirement"
                            :requirements_count="count($assignment['requirements'])"
                            :can_edit="$can_edit"
                        />
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
</section>
