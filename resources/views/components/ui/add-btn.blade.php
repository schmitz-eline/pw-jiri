<button
    type="button"
    {{ $attributes->merge(['class' => 'flex items-center gap-3 text-ash-brown text-xl font-semibold leading-none w-fit cursor-pointer']) }}
>
    @if($slot->isNotEmpty())
        {{ $slot }}
    @else
        {{ __('common.actions.add') }}
    @endif
    <x-icons.add-w-bg width="24" height="24" color="var(--color-ash-brown)"/>
</button>
