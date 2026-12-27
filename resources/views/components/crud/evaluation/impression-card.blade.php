@props(['participation'])

@php
    $field = 'form.impression';
    $id = $participation->id;
@endphp

<fieldset
    class="bg-white rounded-lg p-4 flex flex-col gap-10 shadow-[2px_2px_4px_rgba(45,38,35,0.25)] border-pale-oak border-2"
    aria-labelledby="impression-{{ $id }}-title"
>
    <div class="grid grid-cols-[auto_1fr] gap-5">
        <div class="crud-field">
            <div class="crud-field__content">
                <label for="impression-{{ $id }}-grade">
                    {{ __('common.evaluation.impression.grade') }}
                </label>
                <div class="flex items-center gap-2">
                    <div
                        class="relative flex items-center"
                        x-data="{
                            change(step) {
                                const input = this.$refs.grade;

                                if (step > 0) {
                                    input.stepUp();
                                } else {
                                    input.stepDown();
                                }

                                const value = input.value === ''
                                    ? null
                                    : Number(input.value);

                                if (value !== null && !Number.isFinite(value)) {
                                    return;
                                }

                                $wire.set(
                                    @js("$field.grade"),
                                    value
                                );
                            }
                        }"
                    >
                        <input
                            x-ref="grade"
                            type="number"
                            id="impression-{{ $id }}-grade"
                            min="0"
                            max="20"
                            step="0.01"
                            wire:model.blur="{{ $field }}.grade"
                            autocomplete="off"
                            placeholder="14"
                            class="w-24"
                        >
                        <div class="absolute right-2 flex flex-col">
                            <button
                                type="button"
                                @click="change(0.01)"
                                aria-label="{{ __('common.evaluation.score.increase') }}"
                                title="{{ __('common.evaluation.score.increase') }}"
                                class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                            >
                                <x-icons.up width="10" height="6" color="var(--color-ash-brown)"/>
                            </button>
                            <button
                                type="button"
                                @click="change(-0.01)"
                                aria-label="{{ __('common.evaluation.score.decrease') }}"
                                title="{{ __('common.evaluation.score.decrease') }}"
                                class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                            >
                                <x-icons.down width="10" height="6" color="var(--color-ash-brown)"/>
                            </button>
                        </div>
                    </div>
                    <span class="text-xl text-shadow-grey font-semibold leading-none">
                        / 20
                    </span>
                </div>
            </div>
            @error("$field.grade")
            <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="crud-field">
            <div class="crud-field__content">
                <label for="impression-{{ $id }}-comment">{{ __('common.evaluation.impression.comment') }}</label>
                <div class="relative">
                    <textarea
                        id="impression-{{ $id }}-comment"
                        rows="4"
                        wire:model="{{ $field }}.comment"
                        placeholder="{{ __('common.form.placeholders.impression_comment') }}"
                    ></textarea>
                    <x-icons.textarea-resize
                        width="36"
                        height="36"
                        color="var(--color-ash-brown)"
                    />
                </div>
            </div>
            @error("$field.comment")
            <p class="field__error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</fieldset>
