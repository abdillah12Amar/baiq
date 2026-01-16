<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">🎯</span> Pilih Mode Kuis
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Game
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="{{ route('games.quiz.remaja') }}" class="group block bg-white rounded-[2rem] p-8 shadow-xl border-4 border-accent-purple/20 hover:shadow-2xl hover:scale-105 transition-all">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-extrabold text-ui-dark group-hover:text-accent-purple">Kuis Remaja</h3>
                        <span class="text-4xl">🧠</span>
                    </div>
                    <p class="text-ui-muted text-lg mb-6">Pertanyaan seputar kesehatan mental, anti bullying, dan ketangguhan untuk remaja.</p>
                    <span class="inline-flex items-center px-6 py-3 bg-accent-purple text-white font-bold rounded-xl shadow-lg group-hover:bg-purple-600">Mulai Kuis</span>
                </a>

                <a href="{{ route('games.quiz.ayah') }}" class="group block bg-white rounded-[2rem] p-8 shadow-xl border-4 border-accent-yellow/20 hover:shadow-2xl hover:scale-105 transition-all">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-extrabold text-ui-dark group-hover:text-accent-yellow">Kuis Ayah</h3>
                        <span class="text-4xl">👨‍👧</span>
                    </div>
                    <p class="text-ui-muted text-lg mb-6">Tes pengetahuan Anda tentang peran Ayah dalam keluarga dan kesehatan mental remaja.</p>
                    <span class="inline-flex items-center px-6 py-3 bg-accent-yellow text-ui-dark font-bold rounded-xl shadow-lg group-hover:bg-yellow-300">Mulai Kuis</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
