@props([
    'message',
    'action',
    'label'
])

<div x-data="{ open: false }">
    <button
        type="button"
        class="btn btn--default mt-0.5"
        @click="open = true"
    >
        {{ $label }}
    </button>

    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-lifecycle-action"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center"
    >
        <div
            @click="open = false"
            x-show="open"
            x-transition.opacity.duration.200ms
            class="absolute inset-0 bg-shadow-grey/50"
        ></div>

        <div
            @click.stop
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative font-semibold text-2xl p-5 rounded-sm w-fit flex flex-col gap-10 items-end bg-linen"
        >
            <h2
                class="text-shadow-grey"
                id="confirm-lifecycle-action"
            >
                {{ $message }}
            </h2>
            <div class="flex items-center gap-4">
                <button
                    type="button"
                    class="btn btn--secondary"
                    @click="open = false"
                >
                    {{ __('common.actions.cancel') }}
                </button>

                <button
                    type="button"
                    class="btn btn--default"
                    @click="open = false"
                    wire:click="{{ $action }}"
                    wire:loading.attr="disabled"
                    wire:target="{{ $action }}"
                >
                    {{ $label }}
                </button>
            </div>
        </div>
    </div>
</div>
