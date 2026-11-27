@props(['page_title', 'layout'])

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
    <x-sidebar.sidebar/>
    <main class="app__main-content">
        {{ $slot }}
    </main>
    </body>
@endif
</html>
