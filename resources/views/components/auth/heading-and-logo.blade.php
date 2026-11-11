@props(['heading'])

<div class="flex items-center justify-between">
    <h1 class="primary-title">{{ $heading }}</h1>
    <a
        href="{{ route('onboarding') }}"
        title="{{ __('common.link_titles.back_welcome') }}"
        class="flex items-center gap-4 font-black text-[40px] text-ash-brown"
    >
        {{ __('common.app_name') }}
        <x-icons.logo width="60" height="40" color="var(--color-ash-brown)"/>
    </a>
</div>
