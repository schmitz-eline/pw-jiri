@props(['message'])

<div x-data="{ open: false }">
    <button
        type="button"
        {{ $attributes->merge(['class' => 'btn btn--delete']) }}
        @click="open = true"
    >
        {{ __('common.actions.delete') }}
    </button>

    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        @keydown.escape.window="open = false"
        @click.outside="open = false"
    >
        <div @click="open = false" class="fixed inset-0 bg-shadow-grey/50 flex justify-center items-center"></div>
        <div
            @click.stop
            class="font-semibold text-2xl p-5 rounded-sm w-fit flex flex-col gap-10 items-end bg-linen"
        >
            <p class="text-shadow-grey">{{ $message }}</p>
            <div class="flex items-center gap-5">
                <button
                    type="button"
                    class="btn btn--cancel"
                    @click="open = false"
                >
                    {{ __('common.actions.cancel') }}
                </button>

                <button
                    type="button"
                    class="btn btn--delete"
                    @click="open = false"
                    wire:click="delete"
                >
                    {{ __('common.actions.confirm_delete') }}
                </button>
            </div>
        </div>
    </div>
</div>
