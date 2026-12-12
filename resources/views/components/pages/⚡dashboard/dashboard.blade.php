<main class="app__main-content">
    <h1 class="sr-only">{{ __('common.dashboard.page_title') }}</h1>
    <p class="primary-title">
        {{ __('common.dashboard.greeting', ['user_first_name' => auth()->user()->first_name]) }}
    </p>
</main>
