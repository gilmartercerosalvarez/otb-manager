<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OTB Manager') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-brand-surface dark:bg-[#0a0a0a] text-brand">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                    <span class="text-2xl font-semibold tracking-tight text-brand dark:text-[#EDEDEC]">
                        {{ config('app.name', 'OTB Manager') }}
                    </span>
                    <span class="text-sm text-brand-muted dark:text-[#A1A09A]">
                        {{ __('Session basado authenticacion') }}
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-brand-card dark:bg-[#161615] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
