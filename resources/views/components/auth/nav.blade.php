@props(['class' => 'btn--default'])

<nav class="flex gap-5">
    <x-ui.btn-link href="{{ route('login') }}" class="{{ $class }}">
        {{ __('common.actions.login') }}
    </x-ui.btn-link>
    <x-ui.btn-link href="{{ route('register') }}" class="{{ $class }}">
        {{ __('common.actions.register') }}
    </x-ui.btn-link>
</nav>
