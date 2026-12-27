@props(['implementation'])

@php
    $id = $implementation->id;
    $field = "form.implementations.$id.score";

    $is_exempt = (bool) data_get(
        $this->form->implementations,
        "$id.is_exempt",
        false
    );

    $is_not_evaluated = (bool) data_get(
        $this->form->implementations,
        "$id.score.is_not_evaluated",
        false
    );
@endphp

<fieldset
    class="bg-linen rounded-lg flex flex-col p-4 gap-10 min-h-full"
    aria-labelledby="score-{{ $id }}-title"
>
    <label class="flex items-center gap-2 cursor-pointer text-ash-brown text-xl font-semibold leading-none w-fit">
        {{ __('common.evaluation.score.do_not_evaluate') }}
        <input
            type="checkbox"
            wire:model.live="{{ $field }}.is_not_evaluated"
            class="cursor-pointer w-5 h-5 rounded-lg border-3 border-ash-brown form-checkbox focus:ring-ash-brown text-ash-brown"
        >
    </label>

    @if($is_not_evaluated)
        <span class="text-ash-brown text-[14px] leading-none uppercase px-2 py-1 rounded-full w-fit bg-pale-oak">
            {{ __('common.evaluation.score.not_evaluated') }}
        </span>
    @else
        <div class="grid grid-cols-[auto_1fr] gap-5">
            <div class="crud-field">
                <div class="crud-field__content">
                    <label for="score-{{ $id }}-grade">
                        {{ __('common.evaluation.score.grade') }}
                    </label>
                    <div class="flex items-center gap-2">
                        <div
                            class="relative flex items-center"
                            x-data="{
                                change(step) {
                                    const input = this.$refs.grade;

                                    if (input.disabled) {
                                        return;
                                    }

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
                                id="score-{{ $id }}-grade"
                                min="0"
                                max="20"
                                step="0.01"
                                wire:model.blur="{{ $field }}.grade"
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
                    <label for="score-{{ $id }}-comment">{{ __('common.evaluation.score.comment') }}</label>
                    <div class="relative">
                <textarea
                    id="score-{{ $id }}-comment"
                    rows="4"
                    wire:model="{{ $field }}.comment"
                    placeholder="{{ __('common.form.placeholders.evaluation_comment') }}"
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
    @endif
</fieldset>
