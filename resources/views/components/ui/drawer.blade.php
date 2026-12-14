@props([
    'event',
    'drawer_title'
])

<div
    class="contents"
    x-data="{
        open: false,
        role: null
    }"
    x-on:{{ $event }}.window="
        open = true;
        role = $event.detail.role
    "
    x-on:close-drawer.window="open = false"
>
    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="drawer-title"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50"
    >
        <div
            @click="open = false"
            x-show="open"
            x-transition.opacity.duration.200ms
            class="absolute inset-0 bg-shadow-grey/50"
        ></div>

        <aside
            @click.stop
            x-show="open"
            x-transition:enter="transform transition ease-out duration-300"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="absolute right-0 top-0 w-[40vw] min-h-full flex flex-col gap-20 bg-linen p-10"
        >
            <div class="flex items-center justify-between">
                <h2 id="drawer-title" class="primary-title">
                    {{ $drawer_title }}
                </h2>
                <button
                    type="button"
                    @click="open = false"
                    aria-label="{{ __('common.actions.close_drawer') }}"
                    title="{{ __('common.actions.close_drawer') }}"
                    class="w-fit cursor-pointer"
                >
                    <x-icons.close width="28" height="28" color="var(--color-ash-brown)"/>
                </button>
            </div>

            {{ $slot }}
        </aside>
    </div>
</div>
