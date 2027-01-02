@props([
    'section_title',
    'selected_projects',
    'label',
    'can_edit' => true
])

@php
    use App\Services\AssignmentWeights;

    $id = 'search-assignment';
    $search_model = 'assignments_search';
    $available_assignments = $this->availableAssignments;
    $add_method = 'addProject';
    $remove_method = 'removeProject';

    $percentages = AssignmentWeights::percentages(
        collect($selected_projects)
    );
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

        @if($can_edit)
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

                    <p class="explain">
                        {{ __('common.exams.assignments.coeff.explain') }}
                    </p>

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
        @endif
    </div>

    @if(!empty($selected_projects))
        <ul class="flex flex-col gap-5">
            @foreach($selected_projects as $index => $assignment)
                <li wire:key="assignment-{{ $assignment['id'] }}">
                    <x-crud.exam.assignment-card
                        :idx="$index"
                        :assignment="$assignment"
                        :percentage="$percentages[$assignment['id']] ?? 0"
                        :can_edit="$can_edit"
                    />
                </li>
            @endforeach
        </ul>
    @endif
</section>
