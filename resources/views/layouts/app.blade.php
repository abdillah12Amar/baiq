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
        
        <style>
            .fade-in {
                animation: fadeIn 0.5s ease-out forwards;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            /* Enhanced Animations for Lively Background */
            @keyframes wander {
                0% { transform: translate(0, 0) rotate(0deg); }
                20% { transform: translate(40px, -40px) rotate(10deg); }
                40% { transform: translate(-30px, 30px) rotate(-5deg); }
                60% { transform: translate(30px, 50px) rotate(5deg); }
                80% { transform: translate(-40px, -20px) rotate(-10deg); }
                100% { transform: translate(0, 0) rotate(0deg); }
            }
            .animate-wander { animation: wander 15s ease-in-out infinite; }
            
            @keyframes wander-reverse {     
                0% { transform: translate(0, 0) rotate(0deg); }
                25% { transform: translate(-40px, 30px) rotate(-10deg); }
                50% { transform: translate(30px, -40px) rotate(5deg); }
                75% { transform: translate(40px, 20px) rotate(-5deg); }
                100% { transform: translate(0, 0) rotate(0deg); }
            }
            .animate-wander-reverse { animation: wander-reverse 18s ease-in-out infinite; }

            @keyframes wander-wide {
                0% { transform: translate(0, 0) scale(1); }
                33% { transform: translate(60px, -60px) scale(1.1); }
                66% { transform: translate(-60px, 40px) scale(0.95); }
                100% { transform: translate(0, 0) scale(1); }
            }
            .animate-wander-wide { animation: wander-wide 20s ease-in-out infinite; }
            
            @keyframes pulse-glow {
                0%, 100% { opacity: 0.5; transform: scale(1); }
                50% { opacity: 0.7; transform: scale(1.05); }
            }
            .animate-pulse-glow { animation: pulse-glow 5s ease-in-out infinite; }

            /* Pattern */
            .bg-dots {
                background-image: radial-gradient(#94a3b8 1.5px, transparent 1.5px);
                background-size: 24px 24px;
                opacity: 0.4;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-ui-dark bg-ui-soft relative">
        <!-- Lively Background Wrapper -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <!-- 1. Base Pattern -->
            <div class="absolute inset-0 bg-dots"></div>

            <!-- 2. Colorful Gradient Blobs (Using inline styles to guarantee positioning) -->
            <div class="absolute bg-blue-400/30 rounded-full blur-[90px] animate-wander-wide" 
                 style="top: -10%; left: -10%; width: 50vw; height: 50vw;"></div>
            
            <div class="absolute bg-purple-400/30 rounded-full blur-[90px] animate-wander-wide" 
                 style="bottom: -10%; right: -10%; width: 50vw; height: 50vw; animation-delay: 2s;"></div>
            
            <div class="absolute bg-yellow-300/30 rounded-full blur-[70px] animate-wander-wide" 
                 style="top: 20%; right: 5%; width: 35vw; height: 35vw; animation-delay: 1s;"></div>
            
            <div class="absolute bg-pink-400/30 rounded-full blur-[70px] animate-wander-wide" 
                 style="bottom: 15%; left: 5%; width: 30vw; height: 30vw; animation-delay: 3s;"></div>

            <!-- 3. Floating Game Elements (Scattered with inline styles) -->
            
            <!-- Top Left -->
            <div class="absolute animate-wander" style="top: 15%; left: 8%;">
                <span class="text-6xl opacity-25 filter drop-shadow-sm block">🎮</span>
            </div>
            
            <!-- Top Right -->
            <div class="absolute animate-wander-reverse" style="top: 12%; right: 12%; animation-delay: 1s;">
                <span class="text-6xl opacity-25 filter drop-shadow-sm block">🧩</span>
            </div>

            <!-- Middle Left -->
            <div class="absolute animate-wander-wide" style="top: 45%; left: 5%; opacity: 0.2;">
                <svg width="70" height="70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 8v8M8 12h8" />
                </svg>
            </div>

            <!-- Middle Right -->
            <div class="absolute animate-wander" style="top: 50%; right: 8%; animation-delay: 2.5s;">
                <span class="text-7xl opacity-25 filter drop-shadow-sm block">🚀</span>
            </div>

            <!-- Bottom Left -->
            <div class="absolute animate-wander-reverse" style="bottom: 18%; left: 15%; animation-delay: 0.5s;">
                <span class="text-5xl opacity-25 filter drop-shadow-sm block">⭐</span>
            </div>
            
            <!-- Bottom Right -->
            <div class="absolute animate-wander" style="bottom: 12%; right: 20%; animation-delay: 1.5s;">
                <span class="text-6xl opacity-25 filter drop-shadow-sm block rotate-12">🎲</span>
            </div>

            <!-- 4. Geometric Shapes & Fillers -->
            <div class="absolute animate-wander-reverse" style="top: 28%; left: 30%;">
                <div class="w-10 h-10 border-4 border-yellow-500/30 rounded-lg rotate-12"></div>
            </div>
            
            <div class="absolute animate-wander" style="bottom: 35%; right: 35%; animation-delay: 2s;">
                <div class="w-14 h-14 border-4 border-purple-500/30 rounded-full"></div>
            </div>
            
            <div class="absolute animate-wander-wide" style="top: 65%; left: 45%; animation-duration: 25s;">
                 <div class="w-0 h-0 border-l-[15px] border-l-transparent border-b-[25px] border-b-green-500/30 border-r-[15px] border-r-transparent rotate-45"></div>
            </div>

            <!-- 5. Tiny Particles (Star Dust) -->
            <div class="absolute animate-pulse" style="top: 22%; left: 42%;">
                <span class="text-yellow-500/40 text-2xl">✨</span>
            </div>
            <div class="absolute animate-pulse" style="top: 75%; right: 18%; animation-delay: 1.2s;">
                <span class="text-blue-500/40 text-2xl">✨</span>
            </div>
            <div class="absolute animate-pulse" style="bottom: 25%; left: 55%; animation-delay: 2.4s;">
                <span class="text-purple-500/40 text-2xl">✨</span>
            </div>
             <div class="absolute animate-pulse" style="top: 10%; left: 50%; animation-delay: 3s;">
                <span class="text-pink-500/40 text-2xl">✨</span>
            </div>
        </div>

        <div class="min-h-screen relative z-10 pt-16 safe-area-top safe-area-left safe-area-right safe-area-bottom">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-ui-white shadow-sm sticky top-16 z-30">
                    <div class="max-w-7xl mx-auto py-3 sm:py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="fade-in px-3 py-4 sm:px-6 sm:py-6 lg:px-8 lg:py-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
