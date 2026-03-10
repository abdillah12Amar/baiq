<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Game Kit') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <meta name="theme-color" content="#2563EB">
        <link rel="manifest" href="/manifest.json">
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>
    </head>
    <body class="font-sans text-ui-dark antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-primary via-primary-light to-ui-white">
            <div class="w-full sm:max-w-md md:max-w-4xl mt-6 bg-ui-white shadow-2xl overflow-hidden rounded-3xl grid grid-cols-1 md:grid-cols-2">
                
                <!-- Left Side: Mascot & Branding -->
                <div class="hidden md:flex flex-col justify-center items-center bg-primary-light/50 p-8 text-center relative overflow-hidden">
                    <div class="z-10 animate-bounce-slow">
                        <!-- Mascot Placeholder (Lottie can go here) -->
                        <div class="w-48 h-48 bg-white rounded-full flex items-center justify-center shadow-lg mb-6 border-4 border-primary overflow-hidden">
                            <img src="{{ asset('images/logo.png') }}" alt="Mascot" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold text-primary z-10">Selamat Datang!</h2>
                    <p class="text-ui-muted mt-2 z-10">Mulai petualangan belajarmu di sini.</p>
                    
                    <!-- Decor Circles -->
                    <div class="absolute top-0 left-0 w-32 h-32 bg-accent-purple/20 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                    <div class="absolute bottom-0 right-0 w-40 h-40 bg-accent-green/20 rounded-full translate-x-1/3 translate-y-1/3"></div>
                </div>

                <!-- Right Side: Form -->
                <div class="p-8 md:p-12 flex flex-col justify-center bg-ui-white">
                    <div class="mb-8 flex justify-center md:justify-start">
                        <a href="/" class="flex items-center gap-2">
                            <x-application-logo class="w-10 h-10 fill-current text-primary" />
                            <span class="text-2xl font-bold text-primary">Game Kit</span>
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
