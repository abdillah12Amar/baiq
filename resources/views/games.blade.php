<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-2">
            <h2 class="font-bold text-lg sm:text-2xl text-ui-dark leading-tight flex items-center truncate min-w-0">
                <span class="mr-1 sm:mr-2 shrink-0">🎮</span>
                <span class="truncate">Game Zone</span>
            </h2>
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-sm font-bold bg-accent-yellow/20 text-accent-yellow whitespace-nowrap">
                    🌟 {{ number_format(Auth::user()->xp) }} XP
                </span>
                <a href="{{ route('dashboard') }}" class="text-[11px] sm:text-sm text-ui-muted hover:text-ui-dark underline shrink-0 hidden sm:block">Ke Dashboard</a>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 lg:py-12">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-8">
                <!-- Game 1 -->
                <a href="{{ route('games.puzzle') }}" class="block bg-white rounded-2xl sm:rounded-[2rem] shadow-lg sm:shadow-xl overflow-hidden hover:scale-[1.02] sm:hover:scale-105 transition-transform duration-300 border-4 border-accent-red/20 group cursor-pointer relative">
                    <div class="h-32 sm:h-40 md:h-48 bg-accent-red/10 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-accent-red/5 group-hover:bg-accent-red/10 transition-colors"></div>
                        <img src="{{ asset('images/puzzle.png.png') }}" alt="Puzzle" class="w-20 h-20 sm:w-28 sm:h-28 md:w-36 md:h-36 object-contain drop-shadow-md transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300" />
                    </div>
                    <div class="p-4 sm:p-6 text-center relative z-10 bg-white">
                        <h3 class="text-lg sm:text-2xl font-bold text-ui-dark mb-1 sm:mb-2 group-hover:text-accent-red transition-colors">Puzzle Seru</h3>
                        <p class="text-ui-muted mb-3 sm:mb-6 text-xs sm:text-sm text-pretty line-clamp-2">Susun gambar dan temukan rahasianya!</p>
                        <span class="w-full inline-flex items-center justify-center py-2.5 sm:py-3 bg-accent-red text-white font-bold text-sm sm:text-base rounded-xl shadow-lg hover:bg-red-500 hover:shadow-xl transition-all active:scale-95 touch-target min-h-[44px]">
                            Main Sekarang
                        </span>
                    </div>
                </a>

                <!-- Game 2 -->
                <a href="{{ route('games.quiz.select') }}" class="block bg-white rounded-2xl sm:rounded-[2rem] shadow-lg sm:shadow-xl overflow-hidden hover:scale-[1.02] sm:hover:scale-105 transition-transform duration-300 border-4 border-accent-purple/20 group cursor-pointer relative">
                    <div class="h-32 sm:h-40 md:h-48 bg-accent-purple/10 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-accent-purple/5 group-hover:bg-accent-purple/10 transition-colors"></div>
                        <span class="text-5xl sm:text-7xl md:text-8xl transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">🎯</span>
                    </div>
                    <div class="p-4 sm:p-6 text-center relative z-10 bg-white">
                        <h3 class="text-lg sm:text-2xl font-bold text-ui-dark mb-1 sm:mb-2 group-hover:text-accent-purple transition-colors">Kuis Cerdas</h3>
                        <p class="text-ui-muted mb-3 sm:mb-6 text-xs sm:text-sm text-pretty line-clamp-2">Jawab pertanyaan dan raih skor tertinggi!</p>
                        <span class="w-full inline-flex items-center justify-center py-2.5 sm:py-3 bg-accent-purple text-white font-bold text-sm sm:text-base rounded-xl shadow-lg hover:bg-purple-600 hover:shadow-xl transition-all active:scale-95 touch-target min-h-[44px]">
                            Pilih Mode Kuis
                        </span>
                    </div>
                </a>

                <!-- Game 3 -->
                <a href="{{ route('games.match') }}" class="block bg-white rounded-2xl sm:rounded-[2rem] shadow-lg sm:shadow-xl overflow-hidden hover:scale-[1.02] sm:hover:scale-105 transition-transform duration-300 border-4 border-accent-green/20 group cursor-pointer relative">
                    <div class="h-32 sm:h-40 md:h-48 bg-accent-green/10 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-accent-green/5 group-hover:bg-accent-green/10 transition-colors"></div>
                        <span class="text-5xl sm:text-7xl md:text-8xl transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300">🔗</span>
                    </div>
                    <div class="p-4 sm:p-6 text-center relative z-10 bg-white">
                        <h3 class="text-lg sm:text-2xl font-bold text-ui-dark mb-1 sm:mb-2 group-hover:text-accent-green transition-colors">Kawin Kata</h3>
                        <p class="text-ui-muted mb-3 sm:mb-6 text-xs sm:text-sm text-pretty line-clamp-2">Cocokkan istilah dan maknanya!</p>
                        <span class="w-full inline-flex items-center justify-center py-2.5 sm:py-3 bg-accent-green text-white font-bold text-sm sm:text-base rounded-xl shadow-lg hover:bg-green-600 hover:shadow-xl transition-all active:scale-95 touch-target min-h-[44px]">
                            Main Sekarang
                        </span>
                    </div>
                </a>
                <!-- Game 4 -->
                <a href="{{ route('games.snl') }}" class="block bg-white rounded-2xl sm:rounded-[2rem] shadow-lg sm:shadow-xl overflow-hidden hover:scale-[1.02] sm:hover:scale-105 transition-transform duration-300 border-4 border-blue-400/20 group cursor-pointer relative">
                    <div class="h-32 sm:h-40 md:h-48 bg-blue-50 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-blue-100/40 group-hover:bg-blue-100/60 transition-colors"></div>
                        <span class="text-5xl sm:text-7xl md:text-8xl transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">🐍</span>
                    </div>
                    <div class="p-4 sm:p-6 text-center relative z-10 bg-white">
                        <h3 class="text-lg sm:text-2xl font-bold text-ui-dark mb-1 sm:mb-2 group-hover:text-blue-600 transition-colors">Ular Tangga</h3>
                        <p class="text-ui-muted mb-3 sm:mb-6 text-xs sm:text-sm text-pretty line-clamp-2">Lempar dadu, hindari ular, dan naik tangga!</p>
                        <span class="w-full inline-flex items-center justify-center py-2.5 sm:py-3 bg-blue-600 text-white font-bold text-sm sm:text-base rounded-xl shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all active:scale-95 touch-target min-h-[44px]">
                            Main Sekarang
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
