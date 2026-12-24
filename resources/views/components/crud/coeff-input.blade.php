@props([
    'id',
    'label',
    'model',
])

<div class="crud-field mr-10">
    <div class="crud-field__content">
        <label
            for="{{ $id }}"
            class="sr-only"
        >
            {{ $label }}
        </label>
        <div class="flex items-center gap-2">
            <span class="text-xl text-shadow-grey font-semibold">
                {{ __('common.exams.assignments.coeff.coeff') }} *
            </span>
            <div
                class="relative flex items-center"
                x-data="{
                    change(step) {
                        const input = this.$refs.coeff;

                        if (step > 0) {
                            input.stepUp();
                        } else {
                            input.stepDown();
                        }

                        $wire.set(
                            @js($model),
                            Number(input.value)
                        );
                    }
                }"
            >
                <input
                    x-ref="coeff"
                    type="number"
                    id="{{ $id }}"
                    min="1"
                    max="10"
                    step="1"
                    wire:model.blur.live="{{ $model }}"
                    required
                    placeholder="1"
                    class="w-16"
                >
                <div class="absolute right-2 flex flex-col">
                    <button
                        type="button"
                        @click="change(1)"
                        aria-label="{{ __('common.exams.assignments.coeff.increase') }}"
                        title="{{ __('common.exams.assignments.coeff.increase') }}"
                        class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                    >
                        <x-icons.up width="10" height="6" color="var(--color-ash-brown)"/>
                    </button>
                    <button
                        type="button"
                        @click="change(-1)"
                        aria-label="{{ __('common.exams.assignments.coeff.decrease') }}"
                        title="{{ __('common.exams.assignments.coeff.decrease') }}"
                        class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                    >
                        <x-icons.down width="10" height="6" color="var(--color-ash-brown)"/>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @error($model)
    <p class="field__error">{{ $message }}</p>
    @enderror
</div>
