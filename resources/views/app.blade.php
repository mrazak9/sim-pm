<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ setting('app_name', config('app.name', 'Laravel')) }}</title>

        <!-- Favicon -->
        @if (setting('favicon'))
            <link rel="icon" type="image/x-icon" href="{{ asset(setting('favicon')) }}">
        @else
            <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- App Settings -->
        <script>
            (function() {
                var timestamp = Date.now();
                var addCacheBuster = function(url) {
                    if (!url) return url;
                    var separator = url.indexOf('?') !== -1 ? '&' : '?';
                    return url + separator + 't=' + timestamp;
                };
                window.appSettings = {
                    name: @json(setting('app_name', config('app.name'))),
                    logo: addCacheBuster(@json(setting('logo'))),
                    logoDark: addCacheBuster(@json(setting('logo_dark'))),
                    logoIcon: addCacheBuster(@json(setting('logo_icon'))),
                    favicon: addCacheBuster(@json(setting('favicon'))),
                    primaryColor: @json(setting('primary_color', '#3B82F6')),
                };
            })();
        </script>
    </head>

    <body class="font-sans antialiased">
        <div id="app"></div>
    </body>

</html>
