<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', current_locale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no,  maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="56x56"
        href="{{ asset(get_option('primary_data')['favicon'] ?? 'favicon.png') }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">

    <meta name="app-name" content="{{ config('app.name') }}" />

    <meta name="app-translations" content="{{ getTranslationFile() }}" />

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <script>
        "use strict"
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script src="{{ asset('assets/js/initialLoader.js') }}" async></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom.css') }}" media="all">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom-toastr.css') }}" media="all">
    <link rel="stylesheet" href="{{ asset('assets/css/payment.css') }}">

    @routes

    @php
        $activeModule = $page['props']['activeModule'] ?? null;
        $moduleJsPath = "modules/{$activeModule}/resources/js";
        $moduleJs = "$moduleJsPath/app.js";
    @endphp

    @if ($activeModule)
        @if (Vite::isRunningHot())
            @vite([$moduleJs, "$moduleJsPath/Pages/{$page['component']}.vue"])
        @else
            {{ module_vite(str('build')->append($activeModule)->kebab()->toString(), $moduleJs) }}
        @endif
    @else
        @vite(['resources/js/app.js'])
    @endif

    @if (Vite::isRunningHot())
        @vite(['resources/css/app.css', 'resources/scss/admin/main.scss'])
    @else
        {{ module_vite('build', 'resources/scss/admin/main.scss') }}
    @endif

    @inertiaHead
</head>

<body>
    @include('layouts.loader')
    @inertia
</body>

</html>
