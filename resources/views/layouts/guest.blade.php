<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="flex min-h-screen flex-col items-center px-5 pt-10">
        <x-brand />

        <div class="mt-10 w-full max-w-md rounded-[18px] border border-line bg-white p-8">
            {{ $slot }}
        </div>

        <x-footer-note class="mt-auto" />
    </div>
</body>
</html>