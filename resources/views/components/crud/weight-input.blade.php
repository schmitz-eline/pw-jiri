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
        <div
            class="flex items-center"
        >
            <div
                class="relative flex items-center"
                x-data="{
                    change(step) {
                        const input = this.$refs.weight;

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
                    x-ref="weight"
                    type="number"
                    id="{{ $id }}"
                    min="0"
                    max="100"
                    step="1"
                    wire:model.blur.live="{{ $model }}"
                    required
                    placeholder="0"
                    class="w-20"
                >
                <div class="absolute right-2 flex flex-col">
                    <button
                        type="button"
                        @click="change(1)"
                        aria-label="{{ __('common.exams.assignments.weight.increase') }}"
                        title="{{ __('common.exams.assignments.weight.increase') }}"
                        class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                    >
                        <x-icons.up width="10" height="6" color="var(--color-ash-brown)"/>
                    </button>
                    <button
                        type="button"
                        @click="change(-1)"
                        aria-label="{{ __('common.exams.assignments.weight.decrease') }}"
                        title="{{ __('common.exams.assignments.weight.decrease') }}"
                        class="bg-linen hover:bg-pale-oak p-1 cursor-pointer"
                    >
                        <x-icons.down width="10" height="6" color="var(--color-ash-brown)"/>
                    </button>
                </div>
            </div>
            <span class="text-xl text-ash-brown font-semibold"> %</span>
            <span class="text-xl text-shadow-grey font-semibold"> *</span>
        </div>
    </div>
</div>
