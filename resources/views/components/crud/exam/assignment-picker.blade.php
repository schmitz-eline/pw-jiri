@props([
    'section_title',
    'selected_projects',
    'label',
])

@php
    $id = 'search-assignment';
    $search_model = 'assignments_search';
    $available_assignments = $this->availableAssignments;
    $add_method = 'addProject';
    $remove_method = 'removeProject';
    $total_weight = collect($selected_projects)
        ->sum(fn($assignment) => (int) ($assignment['weight'] ?? 0));
@endphp

<section
    class="assignment-picker__section"
    x-data="{
        highlightedIndex: null,
        open: false,
        focusResult() {
            const buttons = this.$refs.results?.querySelectorAll('.search-result');
            buttons?.[this.highlightedIndex]?.focus();
        }
    }"
    @keydown.arrow-down.prevent="
        highlightedIndex = highlightedIndex === null
            ? 0
            : Math.min(
                highlightedIndex + 1,
                {{ max($available_assignments->count() - 1, 0) }}
            );
        focusResult();
    "
    @keydown.arrow-up.prevent="
        highlightedIndex = highlightedIndex === null
            ? 0
            : Math.max(
                highlightedIndex - 1,
                0
            );
        focusResult();
    "
    @keydown.escape.window="
        highlightedIndex = null;
        open = false;
        $nextTick(() => {
            $refs.search.focus();
        });
    "
>
    <div class="grid grid-cols-[auto_1fr] gap-x-10 gap-y-5 items-center">
        <h2 class="secondary-title" aria-live="polite">
            {{ $section_title }} ({{ count($selected_projects) }})
        </h2>

        <div
            class="assignment-picker__search"
            @click.outside="
                highlightedIndex = null;
                open = false;
            "
        >
            <div class="relative flex items-center gap-10">
                <div class="assignment-picker__search-field">
                    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
                    <input
                        type="search"
                        id="{{ $id }}"
                        class="bg-white"
                        placeholder="{{ __('common.form.placeholders.search_project') }}"
                        wire:model.live.debounce.300ms="{{ $search_model }}"
                        enterkeyhint="search"
                        role="combobox"
                        autocomplete="off"
                        aria-autocomplete="list"
                        aria-haspopup="listbox"
                        :aria-expanded="open"
                        aria-controls="{{ $id }}-results"
                        x-ref="search"
                        @input="
                            highlightedIndex = null;
                            open = true;
                        "
                        @keydown.enter.prevent="
                            const buttons = $refs.results?.querySelectorAll('.search-result');
                            buttons?.[highlightedIndex]?.click();
                        "
                        @keydown.escape.prevent="
                            highlightedIndex = null;
                            open = false;
                        "
                    />
                    <x-icons.search width="20" height="20" color="var(--color-dusty-taupe)"/>
                </div>

                @if(!empty($selected_projects))
                    <div class="flex flex-col gap-2 w-full self-start">
                        <div class="flex items-center justify-between">
                            <div class="text-xl font-semibold leading-none">
                                <span class="text-shadow-grey">
                                    {{ __('common.exams.assignments.weight.weight') }}
                                </span>
                                <span
                                    aria-live="polite"
                                    @class([
                                        'text-feedback' => $total_weight === 100,
                                        'text-error' => $total_weight > 100,
                                        'text-ash-brown' => $total_weight < 100
                                    ])
                                >
                                    {{ $total_weight }} / 100 %
                                </span>
                            </div>
                            @if($total_weight < 100)
                                <p
                                    aria-live="polite"
                                    class="text-ash-brown text-[14px] leading-none"
                                >
                                    {{ __('common.exams.assignments.weight.remaining', ['remaining' => 100 - $total_weight]) }}
                                </p>
                            @elseif($total_weight === 100)
                                <p
                                    aria-live="polite"
                                    class="text-feedback text-[14px] leading-none"
                                >
                                    {{ __('common.exams.assignments.weight.all_good') }}
                                </p>
                            @else
                                <p
                                    aria-live="polite"
                                    class="text-error text-[14px] leading-none"
                                >
                                    {{ __('common.exams.assignments.weight.exceeds', ['excess' => $total_weight - 100]) }}
                                </p>
                            @endif
                        </div>
                        <div
                            class="w-full h-3 bg-pale-oak rounded-full overflow-hidden"
                            role="progressbar"
                            aria-label="{{ __('common.exams.assignments.weight.total') }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow="{{ min(100, max(0, $total_weight)) }}"
                        >
                            <div
                                @class([
                                    'h-full rounded-full transition-all duration-300',
                                    'bg-feedback' => $total_weight === 100,
                                    'bg-error' => $total_weight > 100,
                                    'bg-ash-brown' => $total_weight < 100
                                ])
                                style="width: {{ min(100, max(0, $total_weight)) }}%"
                            ></div>
                        </div>
                        @error('form.assignments')
                        <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if(strlen(trim($this->{$search_model})) >= 2 && $available_assignments->isNotEmpty())
                    <ul
                        class="assignment-picker__search-results"
                        id="{{ $id }}-results"
                        role="listbox"
                        x-ref="results"
                        x-show="open"
                    >
                        @foreach($available_assignments as $index => $project)
                            <li role="option">
                                <button
                                    type="button"
                                    wire:click="{{ $add_method }}('{{ $project->id }}')"
                                    aria-label="{{ __('common.exams.actions.add_assignment', ['name' => $project['name']]) }}"
                                    title="{{ __('common.exams.actions.add_assignment', ['name' => $project['name']]) }}"
                                    class="search-result"
                                    :class="{
                                        'search-result--active': highlightedIndex === {{ $index }}
                                    }"
                                    :tabindex="highlightedIndex === {{ $index }} ? 0 : -1"
                                    :aria-selected="highlightedIndex === {{ $index }}"
                                    @mouseenter="highlightedIndex = {{ $index }}"
                                >
                                    {{ $project->name }}
                                    <x-icons.add-circle width="24" height="24" color="var(--color-feedback)"/>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if(strlen(trim($this->{$search_model})) >= 2 && $available_assignments->isEmpty())
                <div
                    class="assignment-picker__search-empty"
                    x-show="open"
                >
                    <p class="assignment-picker__search-empty-text">
                        {{ __('common.exams.assignments.empty_text') }}
                    </p>
                    <button
                        type="button"
                        class="btn btn--default"
                        @click="
                            $wire.openProjectDrawer(
                                @js($this->{$search_model})
                            );
                            $dispatch('open-project-drawer');
                        "
                    >
                        {{ __('common.exams.actions.create_project') }}
                    </button>
                </div>

                <div class="sr-only" aria-live="polite" aria-atomic="true">
                    {{ $available_assignments->count() }} {{ __('common.exams.aria_results') }}
                </div>
            @endif
        </div>
    </div>

    @if(!empty($selected_projects))
        <ul class="flex flex-col gap-5">
            @foreach($selected_projects as $index => $assignment)
                <li wire:key="assignment-{{ $assignment['id'] }}">
                    <x-crud.exam.assignment-card
                        :idx="$index"
                        :assignment="$assignment"
                    />
                </li>
            @endforeach
        </ul>
    @endif
</section>
