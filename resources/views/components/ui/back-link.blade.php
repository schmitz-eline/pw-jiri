@props(['href'])

<a href="{{ $href }}" class="flex items-center gap-3 text-ash-brown text-[20px] font-semibold w-fit absolute bottom-10 left-10">
    <x-icons.back width="40" height="40" color="var(--color-ash-brown)"/>
    {{ $slot }}
</a>
