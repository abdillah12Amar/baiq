<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
            <span class="mr-2">👋</span> {{ __('Halo, ') . Auth::user()->name . '!' }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showLevelModal: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-primary to-blue-400 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-16 -mt-16 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-12 -mb-12 animate-pulse" style="animation-delay: 1.5s;"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="text-center md:text-left">
                        <h2 class="text-3xl md:text-5xl font-extrabold mb-4 tracking-tight">Siap Berpetualang, {{ Auth::user()->name }}?</h2>
                        <p class="text-lg md:text-xl text-blue-100 mb-8 max-w-lg">Lanjutkan perjalanan belajarmu dan raih lebih banyak bintang hari ini!</p>
                        <a href="{{ route('games.index') }}" class="inline-block px-8 py-4 bg-accent-yellow text-ui-dark font-bold text-lg rounded-full shadow-lg hover:bg-yellow-300 hover:scale-105 transition-all duration-300">
                            Mulai Bermain 🚀
                        </a>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="w-48 h-48 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm border-4 border-white/30 shadow-inner animate-bounce-slow">
                            <span class="text-8xl">🦸</span>
                        </div>  
                    </div>
                </div>
            </div>

            <!-- Progress Section -->
            <div @click="showLevelModal = true" class="bg-white overflow-hidden shadow-lg rounded-3xl p-6 border-b-4 border-primary-light transform transition-all hover:translate-y-1 duration-300 cursor-pointer group relative z-0">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @php
                                $xp = Auth::user()->xp;
                                $level = floor($xp / 1000) + 1;
                                $rank = 'Pemula';
                                if ($xp >= 10000) { $rank = 'Legenda'; }
                                elseif ($xp >= 5000) { $rank = 'Master'; }
                                elseif ($xp >= 2500) { $rank = 'Ahli'; }
                                elseif ($xp >= 1000) { $rank = 'Petualang'; }
                            @endphp
                            <h3 class="text-xl font-bold text-primary group-hover:underline decoration-wavy decoration-accent-yellow">Level Kamu: {{ $level }} ({{ $rank }})</h3>
                            <button @click.stop="showLevelModal = true" class="bg-blue-100 text-blue-600 text-xs font-bold px-2 py-1 rounded-full border border-blue-200 shadow-sm flex items-center gap-1 hover:bg-blue-200 transition-colors z-10 relative">
                                ℹ️ Info Rank
                            </button>
                        </div>
                        <p class="text-sm text-ui-muted">Selesaikan topik untuk mendapatkan XP!</p>
                    </div>
                    <div class="mt-2 md:mt-0">
                         <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-accent-yellow/20 text-accent-yellow">
                            🌟 {{ Auth::user()->xp }} XP
                        </span>
                    </div>
                </div>
                @php
                    // Menggunakan nilai $xp dan $level yang dihitung di atas
                    $currentXp = $xp % 1000;
                    $percentage = ($currentXp / 1000) * 100;
                @endphp
                <div class="w-full bg-ui-soft rounded-full h-8 relative overflow-hidden shadow-inner" x-data="{ width: '0%' }" x-init="setTimeout(() => width = '{{ $percentage }}%', 500)">
                    <div class="bg-gradient-to-r from-primary to-accent-green h-8 rounded-full transition-all duration-1000 ease-out absolute top-0 left-0" :style="'width: ' + width"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-10">
                        <span class="text-sm text-white font-bold drop-shadow-md">{{ $currentXp }} / 1000 XP (Lvl {{ $level }})</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Grid -->
            <h3 class="text-2xl font-bold text-ui-dark mt-4 mb-2">Pencapaian Kamu</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <span class="text-4xl mb-2">🔥</span>
                    <span class="text-2xl font-bold text-ui-dark">{{ isset($streak) ? $streak : 0 }}</span>
                    <span class="text-xs text-ui-muted">Hari Beruntun</span>
                </div>
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <span class="text-4xl mb-2">🏆</span>
                    <span class="text-2xl font-bold text-ui-dark">{{ isset($badges) ? $badges : 0 }}</span>
                    <span class="text-xs text-ui-muted">Badge Diraih</span>
                </div>
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <span class="text-4xl mb-2">📚</span>
                    <span class="text-2xl font-bold text-ui-dark">{{ isset($topicCompleted) ? $topicCompleted : 0 }}</span>
                    <span class="text-xs text-ui-muted">Topik Selesai</span>
                </div>
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <span class="text-4xl mb-2">⭐</span>
                    <span class="text-2xl font-bold text-ui-dark">{{ isset($xp) ? $xp : Auth::user()->xp }}</span>
                    <span class="text-xs text-ui-muted">Total XP</span>
                </div>
            </div>

            <!-- Riwayat Permainan -->
            <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-50 rounded-full -mr-10 -mt-10 opacity-50"></div>
                <h3 class="text-2xl font-bold text-ui-dark mb-6 flex items-center gap-2 relative z-10">
                    📜 Riwayat Permainan
                </h3>
                
                @if(isset($histories) && $histories->count() > 0)
                    <div class="overflow-x-auto relative z-10">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-ui-muted border-b-2 border-gray-100">
                                    <th class="pb-4 pl-2 font-bold uppercase text-xs tracking-wider">Game</th>
                                    <th class="pb-4 font-bold uppercase text-xs tracking-wider">XP</th>
                                    <th class="pb-4 font-bold uppercase text-xs tracking-wider">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($histories as $history)
                                    <tr class="hover:bg-blue-50/50 transition-colors group">
                                        <td class="py-4 pl-2 font-bold text-ui-dark flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-lg shadow-sm group-hover:scale-110 transition-transform">
                                                @if(Str::contains(strtolower($history->game_type), 'puzzle')) 🧩
                                                @elseif(Str::contains(strtolower($history->game_type), 'quiz')) ❓
                                                @elseif(Str::contains(strtolower($history->game_type), 'match')) 🔗
                                                @else 🎮
                                                @endif
                                            </span>
                                            {{ $history->game_type }}
                                        </td>
                                        <td class="py-4 font-black text-green-500 drop-shadow-sm">+{{ $history->xp_earned }} XP</td>
                                        <td class="py-4 text-sm text-gray-400 font-medium">{{ $history->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="#" class="text-primary font-bold text-sm hover:underline">Lihat Semua Riwayat →</a>
                    </div>
                @else
                    <div class="text-center py-8 relative z-10">
                        <div class="text-6xl mb-4 animate-bounce-slow">🎮</div>
                        <p class="text-gray-500 font-medium mb-2">Belum ada riwayat permainan.</p>
                        <p class="text-sm text-gray-400">Ayo mainkan game sekarang dan kumpulkan XP!</p>
                        <a href="{{ route('games.index') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-xl font-bold shadow-lg hover:bg-primary-dark transition-all">
                            Main Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Level Info Modal -->
        <template x-teleport="body">
            <div x-show="showLevelModal" class="relative z-[9999]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                
                <!-- Backdrop -->
                <div x-show="showLevelModal" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>

                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        
                        <!-- Modal Panel -->
                        <div x-show="showLevelModal" 
                             x-transition:enter="ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave="ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             @click.away="showLevelModal = false"
                             class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg max-h-[85vh] flex flex-col">
                            
                            <!-- Modal Header & Close Button -->
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 flex-none">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-2xl font-bold text-primary" id="modal-title">
                                        🏆 Ketentuan Level & XP
                                    </h3>
                                    <button @click="showLevelModal = false" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Modal Body (Scrollable) -->
                            <div class="px-4 py-4 sm:p-6 overflow-y-auto flex-1">
                                <div class="overflow-hidden rounded-xl border border-gray-200">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-primary-light">
                                            <tr>
                                                <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-primary uppercase tracking-wider">Lvl</th>
                                                <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-primary uppercase tracking-wider">Rank</th>
                                                <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-primary uppercase tracking-wider">XP</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr class="hover:bg-blue-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">1</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">🌱 Pemula</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">0 - 999</td>
                                            </tr>
                                            <tr class="hover:bg-blue-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">2</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">🧭 Petualang</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">1k - 2.5k</td>
                                            </tr>
                                            <tr class="hover:bg-blue-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">3</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">⚔️ Ahli</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">2.5k - 5k</td>
                                            </tr>
                                            <tr class="hover:bg-blue-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">4</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">👑 Master</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">5k - 10k</td>
                                            </tr>
                                            <tr class="hover:bg-blue-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">5</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">🔥 Legenda</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">10k+</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse flex-none">
                                <button type="button" class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-transform active:scale-95" @click="showLevelModal = false">
                                    Mengerti!
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
