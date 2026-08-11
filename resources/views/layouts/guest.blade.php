<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="format-detection" content="telephone=no">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="mobile-web-app-capable" content="yes">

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
    <body class="font-sans text-ui-dark antialiased safe-area-top safe-area-bottom safe-area-left safe-area-right">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-3 py-4 sm:pt-0 bg-gradient-to-br from-primary via-primary-light to-ui-white">
            <div class="w-full sm:max-w-md md:max-w-4xl mt-2 sm:mt-6 bg-ui-white shadow-2xl overflow-hidden rounded-2xl sm:rounded-3xl grid grid-cols-1 md:grid-cols-2 max-h-[100dvh] overflow-y-auto">
                
                <!-- Left Side: Mascot & Branding -->
                <div class="hidden md:flex flex-col justify-center items-center bg-primary-light/50 p-6 md:p-8 text-center relative overflow-hidden">
                    <div class="z-10 animate-bounce-slow">
                        <div class="w-36 md:w-48 h-36 md:h-48 bg-white rounded-full flex items-center justify-center shadow-lg mb-6 border-4 border-primary overflow-hidden">
                            <img src="{{ asset('images/logo.png') }}" alt="Mascot" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-primary z-10">Selamat Datang!</h2>
                    <p class="text-ui-muted mt-2 z-10 text-sm md:text-base">Mulai petualangan belajarmu di sini.</p>
                    
                    <!-- Decor Circles -->
                    <div class="absolute top-0 left-0 w-32 h-32 bg-accent-purple/20 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                    <div class="absolute bottom-0 right-0 w-40 h-40 bg-accent-green/20 rounded-full translate-x-1/3 translate-y-1/3"></div>
                </div>

                <!-- Right Side: Form -->
                <div class="p-5 sm:p-8 md:p-12 flex flex-col justify-center bg-ui-white">
                    <div class="mb-6 sm:mb-8 flex justify-center md:justify-start">
                        <a href="/" class="flex items-center gap-2">
                            <x-application-logo class="w-8 h-8 sm:w-10 sm:h-10 fill-current text-primary" />
                            <span class="text-xl sm:text-2xl font-bold text-primary">Game Kit</span>
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
