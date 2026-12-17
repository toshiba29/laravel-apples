<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/js/app.js', 'resources/css/app.css'])
        @stack('styles')
        @stack('scripts')
    </head>
    <body class="antialiased font-sans" style="background-color: antiquewhite">
        <div>
            @if (Route::has('login'))
                <livewire:welcome.navigation />
            @endif
        </div>
        <div class="content">
            @yield('content')
        </div>
    </body>
</html>
