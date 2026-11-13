@props(['page_title', 'layout', 'heading' => null])

    <!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page_title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@if($layout === 'auth')
    <body class="auth__body">
    <x-auth.background/>
    <main class="auth__main-content">
        {{ $slot }}
    </main>
    </body>
@elseif($layout === 'app')
    <body class="app__body">
    <x-app.sidebar.sidebar/>
    <main class="app__main-content">
        @if($page_title === __('common.dashboard.page_title'))
            <h1 class="sro">{{ __('common.dashboard.page_title') }}</h1>
            <p class="primary-title">
                {{ __('common.dashboard.greeting', ['user_first_name' => auth()->user()->first_name]) }}
            </p>
        @else
            <h1 class="primary-title">{{ $heading ?? $page_title }}</h1>
        @endif
        {{ $slot }}
    </main>
    </body>
@endif
</html>
