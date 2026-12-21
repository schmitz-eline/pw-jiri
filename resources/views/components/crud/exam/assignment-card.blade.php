@props(['idx', 'assignment'])

<section
    class="bg-white shadow-[2px_2px_4px_rgba(45,38,35,0.25)] border-pale-oak border-2 rounded-lg flex flex-col gap-10"
    x-data="{ open: false }"
>
    <div class="flex items-center pr-4">
        <button
            type="button"
            class="flex items-center w-full gap-3 cursor-pointer p-4"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="assignment-{{ $assignment['id'] }}-content"
        >
            <span class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-linen rounded-full w-8 min-h-8">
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

        <div class="crud-field mr-10">
            <div class="crud-field__content">
                <label
                    for="assignment-{{ $assignment['id'] }}-weight"
                    class="sr-only"
                >
                    {{ __('common.exams.assignments.weight.weight_of', ['assignment_name' => $assignment['name']]) }}
                </label>
                <div
                    class="flex items-center"
                >
                    <div
                        class="relative flex items-center"
                        x-data="{
                            increment() {
                                const input = this.$refs.weight;
                                input.stepUp();
                                $wire.set(
                                    'form.assignments.{{ $idx }}.weight',
                                    Number(input.value)
                                );
                            },
                            decrement() {
                                const input = this.$refs.weight;
                                input.stepDown();
                                $wire.set(
                                    'form.assignments.{{ $idx }}.weight',
                                    Number(input.value)
                                );
                            }
                        }"
                    >
                        <input
                            x-ref="weight"
                            type="number"
                            id="assignment-{{ $assignment['id'] }}-weight"
                            min="0"
                            max="100"
                            step="1"
                            wire:model.blur.live="form.assignments.{{ $idx }}.weight"
                            placeholder="0"
                            class="w-20"
                        >
                        <div class="absolute right-2 flex flex-col">
                            <button
                                type="button"
                                @click="increment()"
                                aria-label="{{ __('common.exams.assignments.weight.increase') }}"
                                title="{{ __('common.exams.assignments.weight.increase') }}"
                                class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                            >
                                <x-icons.up width="10" height="6" color="var(--color-ash-brown)"/>
                            </button>
                            <button
                                type="button"
                                @click="decrement()"
                                aria-label="{{ __('common.exams.assignments.weight.decrease') }}"
                                title="{{ __('common.exams.assignments.weight.decrease') }}"
                                class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                            >
                                <x-icons.down width="10" height="6" color="var(--color-ash-brown)"/>
                            </button>
                        </div>
                    </div>
                    <span class="text-xl text-ash-brown font-semibold"> %</span>
                </div>
            </div>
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

            <x-ui.add-btn wire:click="addRequirement({{ $idx }})">
                {{ __('common.exams.actions.add_requirement') }}
            </x-ui.add-btn>
        </div>

        @if(!empty($assignment['requirements']))
            <ol class="flex flex-col gap-5">
                @foreach($assignment['requirements'] as $requirement_index => $requirement)
                    <li wire:key="requirement-{{ $assignment['id'] }}-{{ $requirement['id'] }}">
                        <x-crud.exam.requirement-card
                            :assignment_index="$idx"
                            :requirement_index="$requirement_index"
                            :requirement="$requirement"
                            :requirements_count="count($assignment['requirements'])"
                        />
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
</section>
