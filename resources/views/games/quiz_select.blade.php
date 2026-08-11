<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-2">
            <h2 class="font-bold text-lg sm:text-2xl text-ui-dark leading-tight flex items-center truncate min-w-0">
                <span class="mr-1 sm:mr-2 shrink-0">🎯</span>
                <span class="truncate">Pilih Mode Kuis</span>
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center justify-center px-3 py-2 bg-gray-800 border border-transparent rounded-lg font-semibold text-[11px] sm:text-xs text-white uppercase tracking-wider hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 touch-target min-h-[40px] shrink-0">
                &larr; Menu
            </a>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 lg:py-12">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                <a href="{{ route('games.quiz.remaja') }}" class="group block bg-white rounded-2xl sm:rounded-[2rem] p-5 sm:p-8 shadow-xl border-4 border-accent-purple/20 hover:shadow-2xl hover:scale-[1.02] sm:hover:scale-105 transition-all">
                    <div class="flex items-center justify-between mb-3 sm:mb-6 gap-2">
                        <h3 class="text-xl sm:text-2xl font-extrabold text-ui-dark group-hover:text-accent-purple truncate">Kuis Remaja</h3>
                        <span class="text-3xl sm:text-4xl shrink-0">🧠</span>
                    </div>
                    <p class="text-ui-muted text-sm sm:text-lg mb-4 sm:mb-6 text-pretty">Pertanyaan seputar kesehatan mental, anti bullying, dan ketangguhan untuk remaja.</p>
                    <span class="w-full inline-flex items-center justify-center px-5 sm:px-6 py-2.5 sm:py-3 bg-accent-purple text-white font-bold rounded-xl shadow-lg group-hover:bg-purple-600 touch-target min-h-[44px] text-sm sm:text-base">Mulai Kuis</span>
                </a>

                <a href="{{ route('games.quiz.ayah') }}" class="group block bg-white rounded-2xl sm:rounded-[2rem] p-5 sm:p-8 shadow-xl border-4 border-accent-yellow/20 hover:shadow-2xl hover:scale-[1.02] sm:hover:scale-105 transition-all">
                    <div class="flex items-center justify-between mb-3 sm:mb-6 gap-2">
                        <h3 class="text-xl sm:text-2xl font-extrabold text-ui-dark group-hover:text-accent-yellow truncate">Kuis Ayah</h3>
                        <span class="text-3xl sm:text-4xl shrink-0">👨‍👧</span>
                    </div>
                    <p class="text-ui-muted text-sm sm:text-lg mb-4 sm:mb-6 text-pretty">Tes pengetahuan Anda tentang peran Ayah dalam keluarga dan kesehatan mental remaja.</p>
                    <span class="w-full inline-flex items-center justify-center px-5 sm:px-6 py-2.5 sm:py-3 bg-accent-yellow text-ui-dark font-bold rounded-xl shadow-lg group-hover:bg-yellow-300 touch-target min-h-[44px] text-sm sm:text-base">Mulai Kuis</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
