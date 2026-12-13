@props([
    'message',
    'action'
])

<div x-data="{ open: false }">
    @if($slot->isEmpty())
        <button
            type="button"
            class="btn btn--delete"
            @click="open = true"
        >
            {{ __('common.actions.delete') }}
        </button>
    @else
        <button
            type="button"
            class="cursor-pointer block"
            @click="open = true"
            {{ $attributes }}
        >
            {{ $slot }}
        </button>
    @endif

    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-delete"
        @keydown.escape.window="open = false"
        @click.outside="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center"
    >
        <div @click="open = false" class="absolute inset-0 bg-shadow-grey/50"></div>
        <div
            @click.stop
            class="relative font-semibold text-2xl p-5 rounded-sm w-fit flex flex-col gap-10 items-end bg-linen"
        >
            <h2
                class="text-shadow-grey"
                id="confirm-delete"
            >
                {{ $message }}
            </h2>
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
                    wire:click="{{ $action }}"
                >
                    {{ __('common.actions.confirm_delete') }}
                </button>
            </div>
        </div>
    </div>
</div>
