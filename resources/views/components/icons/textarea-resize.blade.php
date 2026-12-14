@props(['width', 'height', 'color'])

<svg width="{{ $width }}" height="{{ $height }}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"
     class="absolute bottom-0 right-0 bg-white border-b-2 border-r-2 border-pale-oak rounded-br-lg pointer-events-none"
     aria-hidden="true"
>
    <path d="M28 9.40733L9.40733 28L8 26.5927L26.5927 8L28 9.40733Z" fill="{{ $color }}"/>
    <path d="M28 15.3842L15.3842 28L13.9768 26.5927L26.5927 13.9768L28 15.3842Z" fill="{{ $color }}"/>
    <path d="M28 21.3619L21.3619 28L19.9546 26.5927L26.5927 19.9546L28 21.3619Z" fill="{{ $color }}"/>
</svg>
