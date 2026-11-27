<x-layout.layout page_title="{{ __('common.dashboard.page_title') }}" layout="app">
    <h1 class="sro">{{ __('common.dashboard.page_title') }}</h1>
    <p class="primary-title">
        {{ __('common.dashboard.greeting', ['user_first_name' => auth()->user()->first_name]) }}
    </p>
</x-layout.layout>
