<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">🔗</span> Kawin Kata (Match the Feelings)
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Utama
            </a>
        </div>
    </x-slot>

    <script>
        function matchGame() {
            return {
                level: 1,
                levels: [
                    {
                        id: 1,
                        title: "Kamus Gaul & Mental Health",
                        subtitle: "Agar Ayah mengerti istilah yang sering dipakai remaja jaman sekarang.",
                        pairs: [
                            { id: 1, left: "Burnout", right: "Kondisi lelah mental dan fisik akibat tekanan tugas." },
                            { id: 2, left: "Red Flag", right: "Tanda-tanda bahaya dalam pertemanan/hubungan." },
                            { id: 3, left: "Validasi", right: "Pengakuan bahwa perasaan seseorang itu penting." },
                            { id: 4, left: "Anxiety", right: "Perasaan cemas berlebihan yang sulit dikontrol." },
                            { id: 5, left: "Boundaries", right: "Batasan pribadi yang harus dihormati orang lain." }
                        ]
                    },
                    {
                        id: 2,
                        title: "Bahasa Kalbu (Ngertiin Ayah)",
                        subtitle: "Agar Remaja paham maksud di balik kata-kata/sikap orang tua.",
                        pairs: [
                            { id: 6, left: '"Hati-hati di jalan"', right: '"Ayah sangat peduli pada keselamatanmu."' },
                            { id: 7, left: '"Tanya Ayah dulu"', right: '"Ayah ingin memastikan kamu membuat keputusan tepat."' },
                            { id: 8, left: '"Sudah makan?"', right: '"Cara sederhana Ayah menunjukkan perhatian."' },
                            { id: 9, left: '"Jangan pulang malam"', right: '"Ayah khawatir dengan keamananmu di luar sana."' },
                            { id: 10, left: '"Belajar yang rajin"', right: '"Ayah ingin kamu punya masa depan yang lebih baik."' }
                        ]
                    },
                    {
                        id: 3,
                        title: "Solusi Konflik",
                        subtitle: "Mencocokkan situasi masalah dengan solusi komunikasi yang benar.",
                        pairs: [
                            { id: 11, left: "Teman Menghina Fisik", right: 'Katakan tegas: "Aku tidak suka kamu bicara begitu."' },
                            { id: 12, left: "Ayah Sedang Marah", right: "Diam sejenak dan tunggu suasana jadi tenang." },
                            { id: 13, left: "Merasa Tidak Adil", right: 'Ajak diskusi tenang dengan kalimat "Aku merasa..."' },
                            { id: 14, left: "Saksi Bullying", right: "Laporkan kepada guru atau orang dewasa terpercaya." },
                            { id: 15, left: "Melakukan Kesalahan", right: "Mengaku jujur, minta maaf, dan perbaiki keadaan." }
                        ]
                    }
                ],
                leftItems: [],
                rightItems: [],
                selectedLeft: null,
                selectedRight: null,
                matchedPairs: [],
                isWrong: false,
                isLevelComplete: false,
                sessionXp: 0,
                savedPairsCount: 0,
                showExitModal: false,

                init() {
                    this.startLevel(1);
                },

                startLevel(lvlId) {
                    this.level = lvlId;
                    this.isLevelComplete = false;
                    this.matchedPairs = [];
                    this.savedPairsCount = 0;
                    this.selectedLeft = null;
                    this.selectedRight = null;
                    
                    let currentLevelData = this.levels.find(l => l.id === lvlId);
                    
                    // Clone arrays to avoid modifying original reference
                    this.leftItems = currentLevelData.pairs.map(p => ({ id: p.id, text: p.left, matched: false }));
                    this.rightItems = currentLevelData.pairs.map(p => ({ id: p.id, text: p.right, matched: false }));
                    
                    // Shuffle right items
                    this.shuffleArray(this.rightItems);
                },

                shuffleArray(array) {
                    for (let i = array.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [array[i], array[j]] = [array[j], array[i]];
                    }
                },

                selectLeft(item) {
                    if (this.matchedPairs.includes(item.id)) return;
                    this.selectedLeft = item;
                    this.checkMatch();
                },

                selectRight(item) {
                    if (this.matchedPairs.includes(item.id)) return;
                    this.selectedRight = item;
                    this.checkMatch();
                },

                checkMatch() {
                    if (this.selectedLeft && this.selectedRight) {
                        if (this.selectedLeft.id === this.selectedRight.id) {
                            // Match!
                            this.matchedPairs.push(this.selectedLeft.id);
                            
                            // Visual feedback for match
                            this.selectedLeft = null;
                            this.selectedRight = null;

                            if (this.matchedPairs.length === this.levels.find(l => l.id === this.level).pairs.length) {
                                setTimeout(() => {
                                    this.isLevelComplete = true;
                                }, 500);
                            }
                        } else {
                            // Wrong!
                            this.isWrong = true;
                            setTimeout(() => {
                                this.selectedLeft = null;
                                this.selectedRight = null;
                                this.isWrong = false;
                            }, 800);
                        }
                    }
                },

                saveXp(amount) {
                    return fetch('{{ route('games.complete') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            xp: amount,
                            game: 'Match Game Level ' + this.level
                        })
                    }).then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                      .then(data => {
                          this.sessionXp += amount;
                          console.log(data.message);
                          // Show simple notification
                          const notification = document.createElement('div');
                          notification.className = 'fixed top-4 right-4 bg-yellow-400 text-black px-6 py-3 rounded-xl shadow-lg font-bold z-50 animate-bounce';
                          notification.innerHTML = `⭐ +${amount} XP!`;
                          document.body.appendChild(notification);
                          setTimeout(() => notification.remove(), 2000);
                      })
                      .catch(err => {
                          console.error('XP Error:', err);
                          alert('Gagal menyimpan XP. Pastikan koneksi internet lancar.');
                      });
                },

                exitGame() {
                    let currentPairs = this.matchedPairs.length;
                    let newPairs = currentPairs - this.savedPairsCount;
                    
                    if (newPairs > 0) {
                        this.saveXp(newPairs * 10).then(() => {
                            this.savedPairsCount = currentPairs;
                            this.showExitModal = true;
                        });
                    } else if (this.sessionXp > 0) {
                        this.showExitModal = true;
                    } else {
                        window.location.href = "{{ route('games.index') }}";
                    }
                },
                
                confirmExit() {
                    window.location.href = "{{ route('games.index') }}";
                },

                nextLevel() {
                    this.saveXp(100);
                    if (this.level < 3) {
                        this.startLevel(this.level + 1);
                    } else {
                        // Game Over or Back to Menu
                        setTimeout(() => {
                             window.location.href = "{{ route('games.index') }}";
                        }, 1000);
                    }
                }
            }
        }
    </script>

    <div class="py-12" x-data="matchGame()">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-xl p-8 border-4 border-accent-green/20 min-h-[600px] flex flex-col">
                
                <!-- Header -->
                <div class="mb-8 text-center">
                    <div class="inline-block px-4 py-1 rounded-full bg-accent-green/10 text-accent-green font-bold text-sm mb-2">
                        LEVEL <span x-text="level"></span>
                    </div>
                    <h3 class="text-3xl font-extrabold text-ui-dark mb-2" x-text="levels[level-1].title"></h3>
                    <p class="text-ui-muted" x-text="levels[level-1].subtitle"></p>
                </div>

                <!-- Game Area -->
                <div class="flex-grow grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 relative" x-show="!isLevelComplete">
                    
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <h4 class="font-bold text-center text-gray-400 mb-4">KATA KUNCI / SITUASI</h4>
                        <template x-for="item in leftItems" :key="item.id">
                            <button 
                                @click="selectLeft(item)"
                                :disabled="matchedPairs.includes(item.id)"
                                class="w-full p-4 rounded-xl text-left transition-all duration-200 border-2 font-bold text-lg relative overflow-hidden"
                                :class="{
                                    'bg-accent-green text-white border-accent-green scale-[1.02] shadow-lg': matchedPairs.includes(item.id),
                                    'bg-blue-100 border-blue-300 text-blue-800 scale-[1.02] ring-2 ring-blue-300': selectedLeft && selectedLeft.id === item.id && !isWrong,
                                    'bg-red-100 border-red-300 text-red-800 animate-shake': selectedLeft && selectedLeft.id === item.id && isWrong,
                                    'bg-white border-gray-200 text-ui-dark hover:border-accent-green hover:bg-green-50': !matchedPairs.includes(item.id) && (!selectedLeft || selectedLeft.id !== item.id)
                                }"
                            >
                                <span x-text="item.text"></span>
                                <div x-show="matchedPairs.includes(item.id)" class="absolute right-4 top-1/2 -translate-y-1/2 text-white">
                                    ✓
                                </div>
                            </button>
                        </template>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        <h4 class="font-bold text-center text-gray-400 mb-4">MAKNA / SOLUSI</h4>
                        <template x-for="item in rightItems" :key="item.id">
                            <button 
                                @click="selectRight(item)"
                                :disabled="matchedPairs.includes(item.id)"
                                class="w-full p-4 rounded-xl text-left transition-all duration-200 border-2 text-base relative overflow-hidden"
                                :class="{
                                    'bg-accent-green text-white border-accent-green scale-[1.02] shadow-lg': matchedPairs.includes(item.id),
                                    'bg-blue-100 border-blue-300 text-blue-800 scale-[1.02] ring-2 ring-blue-300': selectedRight && selectedRight.id === item.id && !isWrong,
                                    'bg-red-100 border-red-300 text-red-800 animate-shake': selectedRight && selectedRight.id === item.id && isWrong,
                                    'bg-white border-gray-200 text-ui-dark hover:border-accent-green hover:bg-green-50': !matchedPairs.includes(item.id) && (!selectedRight || selectedRight.id !== item.id)
                                }"
                            >
                                <span x-text="item.text"></span>
                                <div x-show="matchedPairs.includes(item.id)" class="absolute right-4 top-1/2 -translate-y-1/2 text-white">
                                    ✓
                                </div>
                            </button>
                        </template>
                    </div>

                </div>

                <div class="mt-8 flex justify-center" x-show="!isLevelComplete">
                     <button @click="exitGame" class="px-8 py-3 rounded-xl bg-ui-soft text-ui-dark font-bold hover:bg-gray-200 shadow-sm border border-gray-200">
                        Menu Utama
                    </button>
                </div>

                <!-- Level Complete Modal -->
                <div x-show="isLevelComplete" class="absolute inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                    <div class="absolute inset-0 bg-white/80 backdrop-blur-sm rounded-[2rem]"></div>
                    <div class="relative bg-white rounded-3xl p-8 shadow-2xl border-4 border-accent-green text-center max-w-md w-full animate-bounce-in">
                        <div class="w-24 h-24 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-6 text-5xl">
                            🎉
                        </div>
                        <h2 class="text-3xl font-black text-ui-dark mb-2">Level Selesai!</h2>
                        <p class="text-ui-muted mb-8">Kamu berhasil mencocokkan semua kartu dengan benar.</p>
                        
                        <button @click="nextLevel" class="w-full py-4 bg-accent-green text-white font-bold rounded-xl shadow-lg hover:bg-green-600 transition-all active:scale-95 text-xl">
                            <span x-text="level < 3 ? 'Lanjut Level Berikutnya' : 'Selesai & Kembali ke Menu'"></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Exit Summary Modal -->
        <div x-show="showExitModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;" x-transition.opacity>
            <div class="bg-white p-8 rounded-3xl shadow-2xl max-w-md w-full text-center animate-fade-in-up relative">
                <!-- Close Button -->
                <button @click="showExitModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="w-20 h-20 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                    <span class="text-4xl">👋</span>
                </div>
                <h3 class="text-2xl font-black text-ui-dark mb-2">Permainan Berakhir</h3>
                <p class="text-ui-muted mb-6">Terima kasih sudah bermain! Berikut pencapaianmu sesi ini:</p>
                
                <div class="bg-yellow-50 p-6 rounded-2xl mb-8 border-2 border-yellow-200 transform hover:scale-105 transition-transform">
                    <span class="block text-sm text-yellow-600 font-bold uppercase tracking-wider mb-1">Total XP Diperoleh</span>
                    <span class="block text-5xl font-black text-yellow-500" x-text="'+' + sessionXp + ' XP'"></span>
                </div>
                
                <button @click="confirmExit" class="w-full py-4 rounded-xl font-bold hover:opacity-90 transition-all shadow-lg hover:shadow-xl transform active:scale-95" style="background-color: #1F2937; color: white;">
                    Lanjut ke Menu Utama
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-shake {
            animation: shake 0.4s ease-in-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); opacity: 1; }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }
        .animate-bounce-in {
            animation: bounceIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
    </style>
</x-app-layout>
