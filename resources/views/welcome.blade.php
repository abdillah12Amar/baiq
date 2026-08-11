<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
        <meta name="format-detection" content="telephone=no">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="mobile-web-app-capable" content="yes">
        <title>Game Kit - Belajar Seru</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gradient-to-br from-primary via-primary-light to-white min-h-[100dvh] min-h-screen flex items-center justify-center safe-area-top safe-area-bottom safe-area-left safe-area-right overflow-x-hidden">
        
        <!-- Background Decorations -->
        <div class="absolute top-5 left-5 w-24 sm:w-40 h-24 sm:h-40 bg-accent-purple/30 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-5 right-5 w-32 sm:w-60 h-32 sm:h-60 bg-accent-green/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

        <div class="relative w-full max-w-4xl mx-auto px-4 py-8 sm:px-6 sm:py-12 lg:px-8 text-center z-10">
            <div class="flex justify-center mb-6 sm:mb-8">
                 <div class="w-24 h-24 sm:w-32 sm:h-32 md:w-40 md:h-40 bg-white rounded-full flex items-center justify-center shadow-2xl animate-bounce-slow border-4 sm:border-8 border-primary/20 overflow-hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="Game Kit Logo" class="w-full h-full object-cover">
                </div>
            </div>
            
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-3 sm:mb-4 drop-shadow-md tracking-tight text-balance">Game Kit</h1>
            <p class="text-lg sm:text-xl md:text-2xl text-white/90 mb-8 sm:mb-12 font-medium text-pretty">Belajar Jadi Petualangan Seru!</p>

            <div class="flex justify-center">
                @if (Route::has('login'))
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 w-full max-w-md sm:max-w-none">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-6 sm:px-10 py-3.5 sm:py-4 bg-white text-primary font-bold text-base sm:text-lg rounded-2xl sm:rounded-3xl shadow-lg hover:shadow-2xl hover:scale-[1.02] transition transform duration-300 touch-target min-h-[52px] flex items-center justify-center">
                                🏠 Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 sm:px-10 py-3.5 sm:py-4 bg-white text-primary font-bold text-base sm:text-lg rounded-2xl sm:rounded-3xl shadow-lg hover:shadow-2xl hover:scale-[1.02] transition transform duration-300 flex items-center justify-center gap-2 touch-target min-h-[52px]">
                                <span>🔑</span> Masuk
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 sm:px-10 py-3.5 sm:py-4 bg-accent-yellow text-ui-dark font-bold text-base sm:text-lg rounded-2xl sm:rounded-3xl shadow-lg hover:shadow-2xl hover:scale-[1.02] transition transform duration-300 flex items-center justify-center gap-2 touch-target min-h-[52px]">
                                    <span>✨</span> Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
            
            <div class="mt-10 sm:mt-16 md:mt-20 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-6 max-w-lg sm:max-w-2xl mx-auto">
                 <div class="p-4 sm:p-6 bg-white/20 rounded-2xl sm:rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-3xl sm:text-4xl group-hover:scale-125 block transition">❤️</span>
                 </div>
                 <div class="p-4 sm:p-6 bg-white/20 rounded-2xl sm:rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-3xl sm:text-4xl group-hover:scale-125 block transition">🛡️</span>
                 </div>
                 <div class="p-4 sm:p-6 bg-white/20 rounded-2xl sm:rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-3xl sm:text-4xl group-hover:scale-125 block transition">🗣️</span>
                 </div>
                 <div class="p-4 sm:p-6 bg-white/20 rounded-2xl sm:rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-3xl sm:text-4xl group-hover:scale-125 block transition">📱</span>
                 </div>
            </div>
            
            <p class="mt-8 sm:mt-12 text-white/60 text-xs sm:text-sm">© {{ date('Y') }} Game Kit. Education for Everyone.</p>
        </div>
    </body>
</html>
