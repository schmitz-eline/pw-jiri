@props(['href', 'title', 'text_color', 'logo_color'])

<a
    href="{{ $href }}"
    title="{{ $title }}"
    class="flex items-center gap-4 font-black text-[40px] w-fit {{ $text_color }}"
>
    {{ __('common.app_name') }}
    <x-icons.logo width="60" height="40" color="{{ $logo_color }}"/>
</a>
