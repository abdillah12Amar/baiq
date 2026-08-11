<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg sm:text-2xl text-ui-dark leading-tight flex items-center truncate min-w-0">
            <span class="mr-1 sm:mr-2 shrink-0">👤</span>
            <span class="truncate">{{ __('Profil Saya') }}</span>
        </h2>
    </x-slot>

    @php
        $xp = $user->xp;
        $level = floor($xp / 1000) + 1;
        $currentXp = $xp % 1000;
        $percentage = ($currentXp / 1000) * 100;
        
        $rankNames = [
            1 => 'Pemula',
            2 => 'Petualang',
            3 => 'Ahli',
            4 => 'Master',
            5 => 'Legenda'
        ];
        $rankName = $rankNames[min($level, 5)] ?? 'Legenda';
    @endphp

    <div class="py-4 sm:py-6 lg:py-12">
        <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 lg:space-y-8">
            
            <!-- Profile Header Card (Refined Layout) -->
            <div class="bg-white rounded-2xl sm:rounded-[2rem] shadow-xl overflow-hidden relative border border-gray-100">
                <!-- Decorative Banner -->
                <div class="h-24 sm:h-32 md:h-40 bg-gradient-to-r from-blue-500 to-indigo-600 relative overflow-hidden">
                     <div class="absolute inset-0 bg-white/10" style="background-image: radial-gradient(white 1px, transparent 1px); background-size: 24px 24px; opacity: 0.2;"></div>
                     <div class="absolute bottom-0 left-0 right-0 h-12 sm:h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>

                <div class="px-4 sm:px-6 pt-4 sm:pt-6 pb-5 sm:pb-8">
                    <div class="flex flex-col md:flex-row items-center gap-4 sm:gap-6 md:gap-10 relative">
                        <!-- Avatar Section (Left) -->
                        <div class="relative -mt-12 sm:-mt-16 flex-shrink-0 flex justify-center md:justify-start z-10">
                            <div class="w-24 h-24 sm:w-28 sm:h-28 md:w-36 md:h-36 rounded-full bg-white p-1 sm:p-1.5 shadow-2xl ring-4 ring-white/70">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=256&bold=true" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-2 border-white bg-gray-50">
                            </div>
                            <div class="absolute -bottom-1 sm:bottom-2 bg-yellow-400 text-yellow-900 text-[10px] sm:text-sm font-black px-2.5 sm:px-4 py-1 sm:py-1.5 rounded-full shadow-lg border-2 border-white transform hover:scale-105 transition-transform cursor-help" title="Level Anda saat ini">
                                Lvl {{ $level }}
                            </div>
                        </div>

                        <!-- User Info (Right - Top) -->
                        <div class="flex-1 pt-2 sm:pt-4 md:pt-6 text-center md:text-left min-w-0 w-full">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-4 md:gap-10">
                                <div class="min-w-0 flex-1">
                                    <h1 class="text-xl sm:text-2xl md:text-3xl font-black text-gray-900 break-words tracking-tight mb-1 force-wrap">{{ $user->name }}</h1>
                                    <p class="text-gray-500 font-medium text-xs sm:text-base break-all flex items-center justify-center md:justify-start gap-1.5 sm:gap-2">
                                        <span>📧</span> <span class="truncate">{{ $user->email }}</span>
                                    </p>
                                </div>
                                
                                <!-- Badges Row -->
                                <div class="flex flex-wrap justify-center md:justify-end gap-2 sm:gap-3 flex-shrink-0">
                                     <!-- Rank Badge -->
                                    <div class="group px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl sm:rounded-2xl bg-blue-50 border border-blue-100 flex items-center gap-2 sm:gap-3 hover:bg-blue-100 hover:border-blue-200 transition-all cursor-default">
                                        <span class="text-xl sm:text-2xl group-hover:scale-110 transition-transform">🏆</span>
                                        <div class="text-left">
                                            <p class="text-[9px] sm:text-[10px] text-blue-500 font-bold uppercase tracking-wider leading-none mb-0.5 sm:mb-1">Rank</p>
                                            <p class="text-blue-700 font-bold text-xs sm:text-sm leading-none">{{ $rankName }}</p>
                                        </div>
                                    </div>
                                    <!-- XP Badge -->
                                    <div class="group px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl sm:rounded-2xl bg-yellow-50 border border-yellow-100 flex items-center gap-2 sm:gap-3 hover:bg-yellow-100 hover:border-yellow-200 transition-all cursor-default">
                                        <span class="text-xl sm:text-2xl group-hover:scale-110 transition-transform">⭐</span>
                                        <div class="text-left">
                                            <p class="text-[9px] sm:text-[10px] text-yellow-600 font-bold uppercase tracking-wider leading-none mb-0.5 sm:mb-1">Total XP</p>
                                            <p class="text-yellow-800 font-bold text-xs sm:text-sm leading-none">{{ number_format($xp) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Section (Full Width - Bottom) -->
                    <div class="mt-5 sm:mt-8 bg-gradient-to-r from-indigo-50 via-sky-50 to-emerald-50 rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-indigo-100 relative overflow-hidden group hover:border-indigo-200 transition-colors">
                        <div class="absolute top-0 right-0 w-28 sm:w-40 h-28 sm:h-40 bg-indigo-100 rounded-full -mr-14 sm:-mr-20 -mt-14 sm:-mt-20 opacity-40 group-hover:scale-110 transition-transform duration-700 ease-out"></div>
                        
                        <div class="relative z-10">
                            <div class="flex flex-col sm:flex-row justify-between items-end mb-3 sm:mb-4 gap-2">
                                <div class="w-full sm:w-auto text-center sm:text-left">
                                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider block mb-0.5 sm:mb-1">Level Progress</span>
                                    <div class="text-indigo-600 font-black text-lg sm:text-2xl flex items-baseline justify-center sm:justify-start gap-1">
                                        {{ $currentXp }} <span class="text-gray-400 font-bold text-xs sm:text-sm">/ 1000 XP</span>
                                    </div>
                                </div>
                                <div class="w-full sm:w-auto">
                                     <span class="inline-block text-[10px] sm:text-xs font-bold text-orange-600 uppercase tracking-wider bg-orange-100 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg border border-orange-200 w-full sm:w-auto text-center">
                                        {{ number_format($percentage, 0) }}% Selesai
                                     </span>
                                </div>
                            </div>
                            
                            <div class="w-full bg-white rounded-full h-3.5 sm:h-5 relative overflow-hidden shadow-inner border border-gray-200">
                                <div class="bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 h-full rounded-full transition-all duration-1000 ease-out shadow-[0_0_15px_rgba(249,115,22,0.4)] relative" style="width: {{ $percentage }}%">
                                    <div class="absolute inset-0 bg-[length:15px_15px] sm:bg-[length:20px_20px] bg-[linear-gradient(45deg,rgba(255,255,255,.2)_25%,transparent_25%,transparent_50%,rgba(255,255,255,.2)_50%,rgba(255,255,255,.2)_75%,transparent_75%,transparent)] animate-[moveStripes_1s_linear_infinite]"></div>
                                </div>
                            </div>
                            <style>
                                @keyframes moveStripes {
                                    0% { background-position: 0 0; }
                                    100% { background-position: 20px 20px; }
                                }
                            </style>
                            
                            <p class="text-xs sm:text-sm text-center sm:text-left mt-3 sm:mt-4 text-gray-500 font-medium flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-1.5 sm:gap-2">
                                <span class="flex items-center gap-1.5 sm:gap-2">🔥 <span class="text-gray-600">Semangat! Kurang</span></span>
                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-md font-bold border border-indigo-100 text-xs sm:text-sm">{{ 1000 - $currentXp }} XP</span>
                                <span class="text-gray-600 text-pretty">lagi untuk naik ke Level {{ $level + 1 }}!</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Game History Section -->
            <div class="bg-white rounded-2xl sm:rounded-[2rem] shadow-xl p-4 sm:p-6 md:p-8 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 sm:w-32 h-24 sm:h-32 bg-yellow-50 rounded-full -mr-8 sm:-mr-10 -mt-8 sm:-mt-10 opacity-50"></div>
                <h3 class="text-lg sm:text-2xl font-black text-ui-dark mb-4 sm:mb-6 flex items-center gap-1.5 sm:gap-2 relative z-10">
                    📜 Riwayat Permainan
                </h3>
                
                @if(isset($histories) && $histories->count() > 0)
                    <div class="overflow-x-auto relative z-10 hide-scrollbar-x -mx-4 sm:mx-0 px-4 sm:px-0">
                        <table class="w-full text-left border-collapse min-w-[280px] sm:min-w-full">
                            <thead>
                                <tr class="text-ui-muted border-b-2 border-gray-100">
                                    <th class="pb-3 sm:pb-4 pl-2 font-bold uppercase text-[10px] sm:text-xs tracking-wider whitespace-nowrap">Game</th>
                                    <th class="pb-3 sm:pb-4 font-bold uppercase text-[10px] sm:text-xs tracking-wider whitespace-nowrap">XP</th>
                                    <th class="pb-3 sm:pb-4 font-bold uppercase text-[10px] sm:text-xs tracking-wider whitespace-nowrap">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($histories as $history)
                                    <tr class="hover:bg-blue-50/50 transition-colors group">
                                        <td class="py-3 sm:py-4 pl-2 font-bold text-ui-dark text-sm sm:text-base">
                                            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                                                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-blue-100 flex items-center justify-center text-sm sm:text-lg shadow-sm group-hover:scale-110 transition-transform shrink-0">
                                                    @if(Str::contains(strtolower($history->game_type), 'puzzle')) 🧩
                                                    @elseif(Str::contains(strtolower($history->game_type), 'quiz')) ❓
                                                    @elseif(Str::contains(strtolower($history->game_type), 'match')) 🔗
                                                    @else 🎮
                                                    @endif
                                                </span>
                                                <span class="truncate">{{ $history->game_type }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 sm:py-4 font-black text-green-500 drop-shadow-sm text-sm sm:text-base whitespace-nowrap">+{{ $history->xp_earned }} XP</td>
                                        <td class="py-3 sm:py-4 text-xs sm:text-sm text-gray-400 font-medium whitespace-nowrap">{{ $history->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-6 sm:py-8 relative z-10">
                        <div class="text-4xl sm:text-6xl mb-3 sm:mb-4 animate-bounce-slow">🎮</div>
                        <p class="text-gray-500 font-medium mb-1 sm:mb-2 text-sm sm:text-base">Belum ada riwayat permainan.</p>
                        <p class="text-xs sm:text-sm text-gray-400">Ayo mainkan game sekarang dan kumpulkan XP!</p>
                        <a href="{{ route('games.index') }}" class="inline-flex items-center justify-center mt-3 sm:mt-4 px-5 sm:px-6 py-2.5 sm:py-3 bg-primary text-white rounded-xl font-bold shadow-lg hover:bg-primary-dark transition-all w-full sm:w-auto touch-target min-h-[44px]">
                            Main Sekarang
                        </a>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                <!-- Update Profile -->
                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-[2rem] shadow-lg border border-gray-100 h-full">
                    <div class="flex items-center gap-2.5 sm:gap-3 mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-50">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl sm:text-2xl shadow-sm shrink-0">
                            ✏️
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg sm:text-xl font-black text-ui-dark truncate">Edit Profil</h3>
                            <p class="text-xs sm:text-sm text-ui-muted truncate">Update informasi akun kamu</p>
                        </div>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- Update Password -->
                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-[2rem] shadow-lg border border-gray-100 h-full">
                     <div class="flex items-center gap-2.5 sm:gap-3 mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-50">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-yellow-100 text-yellow-600 flex items-center justify-center text-xl sm:text-2xl shadow-sm shrink-0">
                            🔒
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg sm:text-xl font-black text-ui-dark truncate">Keamanan</h3>
                            <p class="text-xs sm:text-sm text-ui-muted truncate">Ganti password secara berkala</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

             <!-- Delete Account -->
            <div class="bg-red-50 p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-[2rem] shadow-lg border-2 border-red-100">
                 <div class="flex items-center gap-2.5 sm:gap-3 mb-4 sm:mb-6">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white text-red-500 flex items-center justify-center text-xl sm:text-2xl shadow-sm border border-red-100 shrink-0">
                        ⚠️
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg sm:text-xl font-black text-red-800 truncate">Area Berbahaya</h3>
                        <p class="text-xs sm:text-sm text-red-600 truncate">Hapus akun dan data permanen</p>
                    </div>
                </div>
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>
