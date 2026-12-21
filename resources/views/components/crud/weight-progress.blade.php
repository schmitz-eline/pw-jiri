@props([
    'total',
    'error_key' => null
])

@php
    $total = (int) $total;
    $progress = min(100, max(0, $total));
@endphp

<div class="flex flex-col gap-2 w-full self-start">
    <div class="text-xl font-semibold leading-none">
        <span class="text-shadow-grey">
            {{ __('common.exams.assignments.weight.weight') }}
        </span>
        <span
            aria-live="polite"
            @class([
                'text-feedback' => $total === 100,
                'text-error' => $total > 100,
                'text-ash-brown' => $total < 100
            ])
        >
            {{ $total }} / 100 %
        </span>
    </div>
    <div
        class="w-full h-3 bg-pale-oak rounded-full overflow-hidden"
        role="progressbar"
        aria-label="{{ __('common.exams.assignments.weight.total') }}"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="{{ $progress }}"
    >
        <div
            @class([
                'h-full rounded-full transition-all duration-300',
                'bg-feedback' => $total === 100,
                'bg-error' => $total > 100,
                'bg-ash-brown' => $total < 100
            ])
            style="width: {{ $progress }}%"
        ></div>
    </div>
    @error($error_key)
    <p class="field__error">{{ $message }}</p>
    @enderror
</div>
