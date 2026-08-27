<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>window.EDUSPHERE_API = "{{ config('eduspere.api_url') }}";</script>
    <script>window.fetch = (function(orig) { return function(input, init) { init = init || {}; init.headers = Object.assign({}, init.headers, { 'ngrok-skip-browser-warning': 'true' }); return orig.call(window, input, init); }; })(window.fetch);</script>
    <title>@yield('title', config('app.name', 'EduSphere'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        @yield('content')
    </div>
</body>
</html>
