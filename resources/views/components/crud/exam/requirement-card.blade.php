@props([
    'assignment_index',
    'requirement_index',
    'requirement',
    'requirements_count',
    'can_edit' => true
])

@php
    $field = "form.assignments.$assignment_index.requirements.$requirement_index";
    $id = "requirement-$assignment_index-$requirement_index";
@endphp

<div class="bg-linen rounded-lg flex flex-col p-4 gap-8">
    <div @if($can_edit) class="flex items-center justify-between" @else class="flex items-center gap-3" @endif>
        <span class="flex items-center justify-center text-xl font-semibold text-ash-brown bg-pale-oak rounded-full w-8 min-h-8">
            {{ $requirement_index + 1 }}
        </span>

        @if(!$can_edit)
            <span class="text-shadow-grey text-xl font-semibold">
                {{ $requirement['name'] }} ({{ $requirement['type'] === 'link' ? __('common.form.labels.resource_url') : mb_strtolower(__('common.form.labels.resource_file'), 'UTF-8') }})
            </span>
        @endif

        @if($can_edit && $requirements_count > 1)
            <button
                type="button"
                wire:click="removeRequirement({{ $assignment_index }}, {{ $requirement_index }})"
                aria-label="{{ __('common.exams.actions.remove_requirement') }}"
                title="{{ __('common.exams.actions.remove_requirement') }}"
                class="w-fit cursor-pointer"
            >
                <x-icons.close width="24" height="24" color="var(--color-error)"/>
            </button>
        @endif
    </div>

    @if($can_edit)
        <div class="grid grid-cols-2 gap-5">
            <div class="crud-field">
                <x-crud.input-w-label
                    label="{{ __('common.form.labels.resource_name') }}"
                    type="text"
                    id="requirement-name-{{ $id }}"
                    placeholder="{{ empty($requirement['name']) ? __('common.form.placeholders.resource_name') : '' }}"
                    wire:model="{{ $field }}.name"
                />
                @error("$field.name")
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="crud-field">
                <div class="crud-field__content">
                    <label for="requirement-type-{{ $id }}">
                        {{ __('common.form.labels.resource_type') }} *
                    </label>
                    <div
                        class="relative"
                        x-data="{
                        open: false,
                        justChanged: false,
                        expand: @js(__('common.actions.expand_select')),
                        collapse: @js(__('common.actions.collapse_select'))
                    }"
                        @click.outside="open = false"
                        wire:ignore.self
                    >
                        <select
                            id="requirement-type-{{ $id }}"
                            wire:model.live="{{ $field }}.type"
                            required
                            class="bg-pale-oak text-ash-brown text-xl font-semibold rounded-lg p-2 w-full cursor-pointer appearance-none"
                            :aria-label="open ? collapse : expand"
                            :title="open ? collapse : expand"
                            @click="if (!justChanged) open = !open"
                            @change="open = false; justChanged = true; setTimeout(() => justChanged = false, 150)"
                            @blur="open = false"
                            @keydown.escape="open = false"
                        >
                            <option value="link">{{ __('common.form.labels.resource_url') }}</option>
                            <option value="file">{{ __('common.form.labels.resource_file') }}</option>
                        </select>
                        <div class="absolute inset-y-0 right-2 pointer-events-none flex items-center">
                            <div
                                class="origin-center transition-transform duration-200"
                                :class="{ 'rotate-180': open }"
                            >
                                <x-icons.down width="20" height="12" color="var(--color-ash-brown)"/>
                            </div>
                        </div>
                    </div>
                </div>
                @error("$field.type")
                <p class="field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    @endif
</div>
