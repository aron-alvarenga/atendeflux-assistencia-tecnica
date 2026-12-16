@props([
    'title' => null,
    'bodyClass' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#051C12">

    <title>{{ $title ? $title.' · '.config('app.name') : config('app.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body @class([$bodyClass])>
    {{ $slot }}

    {{ $scripts ?? '' }}
</body>
</html>
