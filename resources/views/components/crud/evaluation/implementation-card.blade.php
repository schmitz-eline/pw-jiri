@props([
    'idx',
    'implementation'
])

@php
    $assignment = $implementation->assignment;
    $project = $assignment->project;
@endphp

<section
    class="bg-white shadow-[2px_2px_4px_rgba(45,38,35,0.25)] border-pale-oak border-2 rounded-lg flex flex-col gap-10"
    x-data="{ open: false }"
>
    <button
        type="button"
        class="flex items-center justify-between w-full cursor-pointer p-4"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="implementation-{{ $implementation->id }}-content"
    >
        <div class="flex items-center gap-3">
            <span class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-linen rounded-full w-8 min-h-8">
                {{ $idx+1 }}
            </span>

            <h3 class="text-xl text-shadow-grey font-semibold leading-none">
                {{ $project->name }} ({{ $assignment->weight }} %)
            </h3>
        </div>

        <div
            class="origin-center transition-transform duration-200"
            :class="{ 'rotate-180': open }"
        >
            <x-icons.down width="20" height="12" color="var(--color-ash-brown)"/>
        </div>
    </button>

    <section
        id="implementation-{{ $implementation->id }}-content"
        class="flex flex-col gap-5 px-4 pb-4"
        x-show="open"
        x-collapse.duration.250ms
        x-cloak
    >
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
    </section>
</section>
