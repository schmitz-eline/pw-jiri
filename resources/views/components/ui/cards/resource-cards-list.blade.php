@props([
    'resources',
])

<section class="resources__section">
    <div class="flex gap-10 items-center">
        <h2 class="secondary-title">
            {{ __('common.resources.section_title', ['total' => count($resources)]) }}
        </h2>
        <x-ui.add-btn wire:click="addResource">{{ __('common.actions.add_resource') }}</x-ui.add-btn>
    </div>

    @if(!empty($resources))
        <ol class="resources__list">
            @foreach($resources as $index => $resource)
                <li wire:key="resource-{{ $resource['id'] }}">
                    <x-ui.cards.resource-card
                        :idx="$index"
                        :resource="$resource"
                    />
                </li>
            @endforeach
        </ol>
    @endif
</section>
