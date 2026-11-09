<x-layout.layout page_title="{{ __('common.onboarding.page_title') }}" layout="auth">

    <x-auth.heading-and-logo heading="{{ __('common.onboarding.heading') }}"/>

    <p class="font-semibold text-[28px] text-ash-brown">{{ __('common.onboarding.description') }}</p>

    <nav class="flex gap-5">
        <x-auth.nav-link href="#">
            {{ __('common.actions.login') }}
        </x-auth.nav-link>
        <x-auth.nav-link href="#">
            {{ __('common.actions.register') }}
        </x-auth.nav-link>
    </nav>

</x-layout.layout>
