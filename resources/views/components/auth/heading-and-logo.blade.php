@props(['heading'])

<div class="flex items-center justify-between">
    <h1 class="primary-title">{{ $heading }}</h1>

    <x-ui.logo-link
        href="{{ route('onboarding') }}"
        title="{{ __('common.link_titles.back_welcome') }}"
        text_color="text-ash-brown"
        logo_color="var(--color-ash-brown)"
    />
</div>
