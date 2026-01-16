<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Game Kit - Belajar Seru</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gradient-to-br from-primary via-primary-light to-white min-h-screen flex items-center justify-center overflow-hidden">
        
        <!-- Background Decorations -->
        <div class="absolute top-10 left-10 w-40 h-40 bg-accent-purple/30 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-60 h-60 bg-accent-green/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

        <div class="relative max-w-7xl mx-auto p-6 lg:p-8 text-center z-10">
            <div class="flex justify-center mb-8">
                 <div class="w-40 h-40 bg-white rounded-full flex items-center justify-center shadow-2xl animate-bounce-slow border-8 border-primary/20 overflow-hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="Game Kit Logo" class="w-full h-full object-cover">
                </div>
            </div>
            
            <h1 class="text-6xl font-extrabold text-white mb-4 drop-shadow-md tracking-tight">Game Kit</h1>
            <p class="text-2xl text-white/90 mb-12 font-medium">Belajar Jadi Petualangan Seru!</p>

            <div class="flex justify-center gap-6">
                @if (Route::has('login'))
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-10 py-4 bg-white text-primary font-bold text-lg rounded-3xl shadow-lg hover:shadow-2xl hover:scale-105 transition transform duration-300">
                                🏠 Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-10 py-4 bg-white text-primary font-bold text-lg rounded-3xl shadow-lg hover:shadow-2xl hover:scale-105 transition transform duration-300 flex items-center justify-center gap-2">
                                <span>🔑</span> Masuk
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-10 py-4 bg-accent-yellow text-ui-dark font-bold text-lg rounded-3xl shadow-lg hover:shadow-2xl hover:scale-105 transition transform duration-300 flex items-center justify-center gap-2">
                                    <span>✨</span> Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
            
            <div class="mt-20 grid grid-cols-4 gap-6 max-w-2xl mx-auto">
                 <div class="p-6 bg-white/20 rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-4xl group-hover:scale-125 block transition">❤️</span>
                 </div>
                 <div class="p-6 bg-white/20 rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-4xl group-hover:scale-125 block transition">🛡️</span>
                 </div>
                 <div class="p-6 bg-white/20 rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-4xl group-hover:scale-125 block transition">🗣️</span>
                 </div>
                 <div class="p-6 bg-white/20 rounded-3xl backdrop-blur-md shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer group">
                    <span class="text-4xl group-hover:scale-125 block transition">📱</span>
                 </div>
            </div>
            
            <p class="mt-12 text-white/60 text-sm">© {{ date('Y') }} Game Kit. Education for Everyone.</p>
        </div>
    </body>
</html>
