@props(['hideLogo' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Alvexa') }}</title>
    <link rel="icon" href="{{ asset('images/alvexa-logo2.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .hero-gradient {
            background: radial-gradient(circle at center, rgba(16, 185, 129, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
        }

        .glass-nav {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="bg-gray-950 text-white antialiased selection:bg-emerald-500 selection:text-white">
    @include('layouts.partials.header')

    <div class="min-h-screen flex flex-col justify-center items-center pt-20 relative overflow-hidden">
        <div class="absolute inset-0 hero-gradient pointer-events-none"></div>

        <div class="z-10 w-full max-w-md px-6 py-8">
            @if(!$hideLogo)
                <div class="flex justify-center my-5">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/alvexa-full.png') }}" class="h-60 w-auto" alt="Alvexa Logo" />
                    </a>
                </div>
            @endif

            <div
                class="w-full sm:max-w-md mt-6 px-6 py-4 bg-gray-900 shadow-2xl overflow-hidden sm:rounded-2xl border border-white/10">
                {{ $slot }}
            </div>
        </div>
    </div>

    @include('layouts.partials.footer')
</body>

</html>