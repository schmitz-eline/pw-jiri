@props([
    'participation',
    'progress'
])

@php
    $evaluators = $progress['evaluators'];
    $assignments = $progress['assignments'];
    $weighted_average = $progress['weighted_average'];
    $is_incomplete = $progress['is_incomplete'];
@endphp

<div class="flex flex-col gap-5">
    <div class="table-container evaluation-progress">
        <table aria-labelledby="evaluation-progress-title">
            <thead>
            <tr>
                <th scope="col" class="sticky left-0 z-1">
                    {{ trans_choice('common.exams.assignments.assignment', count($participation->implementations)) }}
                </th>
                @foreach($evaluators as $evaluator)
                    <th scope="col">
                        {{ $evaluator['name'] }}
                    </th>
                @endforeach
                <th scope="col">
                    {{ __('common.evaluation.progress.assignment_average') }}
                </th>
            </tr>
            </thead>

            <tbody>
            @foreach($assignments as $assignment)
                <tr>
                    <th scope="row" class="sticky left-0 z-1">
                        {{ $assignment['name'] }}
                        <p class="explain mt-2">
                            {{ __('common.evaluation.progress.coeff') }} {{ $assignment['coefficient'] }}
                            ({{ number_format($assignment['percentage']) }} %)
                        </p>
                    </th>

                    @if($assignment['is_exempt'])
                        <td
                            colspan="{{ count($evaluators) + 1 }}"
                            class="exempt"
                        >
                            {{ __('common.evaluation.exempted') }}
                        </td>
                    @else
                        @foreach($assignment['scores'] as $score)
                            @if($score['is_not_evaluated'])
                                <td class="not_evaluated">
                                    {{ __('common.evaluation.score.not_evaluated') }}
                                </td>
                            @else
                                <td>
                                    @if($score['grade'] !== null)
                                        {{ number_format((float)$score['grade'], 2, ',', ' ') }}
                                    @else
                                        <span class="text-ash-brown">-</span>
                                    @endif
                                </td>
                            @endif
                        @endforeach

                        <td class="assignment-average">
                            @if($assignment['assignment_average'] !== null)
                                {{ number_format($assignment['assignment_average'], 2, ',', ' ') }}
                            @else
                                <span class="text-ash-brown">-</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>

            <tfoot>
            <tr>
                <th
                    scope="row"
                    colspan="{{ count($evaluators) + 1 }}"
                >
                    <span>{{ __('common.evaluation.progress.weighted_average') }}</span>
                </th>
                <td class="weighted-average">
                    @if($weighted_average !== null)
                        {{ number_format($weighted_average, 2, ',', ' ') }}
                    @else
                        <span class="text-ash-brown">-</span>
                    @endif
                </td>
            </tr>
            </tfoot>
        </table>
    </div>

    @if($is_incomplete)
        <p class="incomplete-result self-end">
            {{ __('common.evaluation.progress.incomplete') }}
        </p>
    @endif
</div>
