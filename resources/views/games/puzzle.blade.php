<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3 min-w-0 w-full">
            <h2 class="font-bold text-lg sm:text-2xl text-gray-800 leading-tight flex items-center min-w-0 truncate">
                <span class="mr-1 sm:mr-2 shrink-0">🧩</span>
                <span class="truncate">Puzzle Susun Momen</span>
            </h2>
            <button @click="exitGame" class="inline-flex items-center px-3 py-2 sm:px-4 sm:py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-[10px] sm:text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shrink-0 touch-target min-h-[40px]">
                <span class="hidden sm:inline">&larr; Menu Utama</span>
                <span class="sm:hidden">&larr; Menu</span>
            </button>
        </div>
    </x-slot>

    <script>
        function puzzleGame() {
            return {
                level: 1,
                gridSize: 2,
                pieces: [],
                selectedPiece: null,
                isComplete: false,
                moves: 0,
                levels: [
                    { 
                        id: 1, 
                        name: 'Pelukan Penenang', 
                        size: 2, 
                        msg: 'Rumah adalah tempat teraman untuk menumpahkan segala rasa.',
                        img: '{{ asset('images/puzzle.png.png') }}'
                    },
                    { 
                        id: 2, 
                        name: 'Lawan Perundungan', 
                        size: 3, 
                        msg: 'Keberanian bukan tentang kekuatan fisik, tapi tentang membela yang benar.',
                        img: '{{ asset('images/puzzle.png (2).png') }}'
                    },
                    { 
                        id: 3, 
                        name: 'Koneksi Tanpa Layar', 
                        size: 4, 
                        msg: 'Koneksi terbaik adalah tatap mata, bukan tatap layar.',
                        img: '{{ asset('images/puzzle.png (3).png') }}'
                    },
                    { 
                        id: 4, 
                        name: 'Mendengar Aktif', 
                        size: 5, 
                        msg: 'Mendengar adalah cara paling tulus untuk mengatakan "Aku Sayang Kamu".',
                        img: '{{ asset('images/puzzle.png (4).png') }}'
                    }
                ],
                
                isGameComplete: false,
                sessionXp: 0,
                showExitModal: false,

                init() {
                    this.startLevel(1);
                },
                
                startLevel(lvlId) {
                    this.level = lvlId;
                    let lvl = this.levels.find(l => l.id === lvlId);
                    this.gridSize = lvl.size;
                    this.pieces = [];
                    this.isComplete = false;
                    this.moves = 0;
                    this.selectedPiece = null;
                    
                    let total = this.gridSize * this.gridSize;
                    for(let i=0; i<total; i++) {
                        this.pieces.push({ id: i, currentPos: i, correctPos: i });
                    }
                    
                    this.shuffle();
                },
                
                shuffle() {
                    let array = this.pieces.map(p => p.currentPos);
                    // Fisher-Yates shuffle
                    for (let i = array.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [array[i], array[j]] = [array[j], array[i]];
                    }
                    
                    // Assign back
                    this.pieces.forEach((p, index) => {
                        p.currentPos = array[index];
                    });
                    
                    // Avoid auto-solve case (rare but possible)
                    if (this.pieces.every(p => p.currentPos === p.correctPos)) {
                        this.shuffle();
                    }
                },
                
                select(piece) {
                    if (this.isComplete) return;
                    
                    if (this.selectedPiece === null) {
                        this.selectedPiece = piece;
                    } else {
                        // Swap logic
                        let pos1 = this.selectedPiece.currentPos;
                        let pos2 = piece.currentPos;
                        
                        this.selectedPiece.currentPos = pos2;
                        piece.currentPos = pos1;
                        
                        this.selectedPiece = null;
                        this.moves++;
                        this.checkWin();
                    }
                },
                
                saveXp(amount) {
                    fetch('{{ route('games.complete') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            xp: amount,
                            game: 'Puzzle Level ' + this.level
                        })
                    }).then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                      .then(data => {
                          this.sessionXp += amount;
                          console.log(data.message);
                          // Show notification
                          const notification = document.createElement('div');
                          notification.className = 'fixed top-4 right-4 bg-yellow-400 text-black px-6 py-3 rounded-xl shadow-lg font-bold z-50 animate-bounce';
                          notification.innerHTML = `⭐ +${amount} XP!`;
                          document.body.appendChild(notification);
                          setTimeout(() => notification.remove(), 3000);
                      })
                      .catch(err => {
                          console.error('XP Error:', err);
                          alert('Gagal menyimpan XP. Pastikan koneksi internet lancar.');
                      });
                },

                checkWin() {
                    let win = this.pieces.every(p => p.currentPos === p.correctPos);
                    if (win) {
                        this.isComplete = true;
                        this.saveXp(50 * this.level);
                        
                        if (this.level === this.levels.length) {
                             setTimeout(() => {
                                 this.isGameComplete = true;
                                 this.saveXp(500); // Save the 500 XP bonus
                             }, 1000);
                        }
                    }
                },
                
                getBackgroundStyle(piece) {
                    if (!piece) return '';
                    let lvl = this.levels.find(l => l.id === this.level);
                    let row = Math.floor(piece.correctPos / this.gridSize);
                    let col = piece.correctPos % this.gridSize;
                    
                    let size = this.gridSize;
                    let percentX = (col / (size - 1)) * 100;
                    let percentY = (row / (size - 1)) * 100;
                    
                    // Fallback to simpler percent if NaN (size=1 case, though size>=2 usually)
                    if (isNaN(percentX)) percentX = 0;
                    if (isNaN(percentY)) percentY = 0;

                    return `background-image: url('${lvl.img}'); background-size: ${size * 100}% ${size * 100}%; background-position: ${percentX}% ${percentY}%;`;
                },
                
                nextLevel() {
                    if (this.level < 4) {
                        this.startLevel(this.level + 1);
                    }
                },
                
                exitGame() {
                    if (this.sessionXp > 0) {
                        this.showExitModal = true;
                    } else {
                        window.location.href = "{{ route('games.index') }}";
                    }
                },
                
                confirmExit() {
                    window.location.href = "{{ route('games.index') }}";
                }
            }
        }
    </script>

    <div class="py-4 sm:py-6 lg:py-12" x-data="puzzleGame()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl sm:rounded-[2rem] shadow-xl p-4 sm:p-6 md:p-8 border-4 border-red-200">
                
                <!-- Header Info -->
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-5 sm:mb-8 gap-3 sm:gap-4">
                    <div class="min-w-0 w-full md:w-auto">
                        <h3 class="text-xl sm:text-2xl font-extrabold text-gray-800 text-pretty" x-text="levels[level-1].name"></h3>
                        <p class="text-gray-500 text-sm sm:text-base">Level <span x-text="level"></span> - <span x-text="gridSize*gridSize"></span> Keping</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:gap-4 w-full md:w-auto">
                        <div class="bg-red-100 text-red-500 px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap flex-1 md:flex-none text-center">
                            Langkah: <span x-text="moves"></span>
                        </div>
                        <button @click="shuffle" class="bg-gray-100 text-gray-800 px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl font-bold hover:bg-gray-200 text-xs sm:text-sm whitespace-nowrap touch-target min-h-[40px] flex-1 md:flex-none justify-center" x-show="!isComplete">
                            Acak Ulang
                        </button>
                    </div>
                </div>

                <!-- Puzzle Grid -->
                <div class="relative w-full max-w-[500px] mx-auto bg-gray-200 rounded-xl overflow-hidden shadow-inner mb-5 sm:mb-8 aspect-square grid-container-puzzle" x-show="!isComplete">
                    <div class="w-full h-full grid gap-[2px] sm:gap-1" :style="`grid-template-columns: repeat(${gridSize}, 1fr); grid-template-rows: repeat(${gridSize}, 1fr);`">
                        <template x-for="(piece, index) in pieces.sort((a,b) => a.currentPos - b.currentPos)" :key="piece.id">
                            <div class="relative w-full h-full cursor-pointer transition-all duration-200"
                                 :class="selectedPiece && selectedPiece.id === piece.id ? 'ring-2 sm:ring-4 ring-red-500 z-10 scale-95' : 'hover:opacity-90'"
                                 @click="select(piece)">
                                <div class="w-full h-full bg-gray-400 bg-no-repeat rounded-sm sm:rounded-md shadow-sm border border-white/20 flex items-center justify-center text-[8px] sm:text-xs text-white/50"
                                     :style="getBackgroundStyle(piece)">
                                     <span class="sr-only" x-text="piece.id"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Win State -->
                <div x-show="isComplete && !isGameComplete" class="text-center py-4 sm:py-8 animate-fade-in-up">
                    <div class="w-full max-w-[350px] sm:max-w-[400px] mx-auto mb-4 sm:mb-6 rounded-xl sm:rounded-2xl overflow-hidden shadow-2xl ring-4 sm:ring-8 ring-red-200">
                        <img :src="levels[level-1].img" class="w-full h-auto">
                    </div>
                    
                    <h2 class="text-2xl sm:text-3xl font-black text-red-500 mb-3 sm:mb-4 text-balance">Luar Biasa!</h2>
                    <div class="bg-red-100 p-4 sm:p-6 rounded-xl sm:rounded-2xl max-w-2xl mx-auto mb-5 sm:mb-8">
                        <p class="text-base sm:text-xl text-gray-800 font-medium italic text-pretty">
                            "<span x-text="levels[level-1].msg"></span>"
                        </p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-center gap-2 sm:gap-4">
                        <button @click="exitGame" class="px-6 sm:px-8 py-2.5 sm:py-3 rounded-xl bg-gray-200 text-gray-900 font-bold hover:bg-gray-300 border border-gray-300 w-full sm:w-auto touch-target min-h-[44px] text-sm sm:text-base order-2 sm:order-1">
                            Menu Utama
                        </button>
                        <button x-show="level < 4" @click="nextLevel" class="px-6 sm:px-8 py-2.5 sm:py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg w-full sm:w-auto touch-target min-h-[44px] text-sm sm:text-base order-1 sm:order-2" style="background-color: #DC2626; color: white;">
                            Level Selanjutnya
                        </button>
                    </div>
                </div>

                <!-- All Levels Completed State -->
                <div x-show="isGameComplete" class="text-center py-4 sm:py-8 animate-fade-in-up" style="display: none;">
                    <div class="w-24 h-24 sm:w-32 sm:h-32 mx-auto mb-4 sm:mb-6 bg-yellow-100 rounded-full flex items-center justify-center animate-bounce">
                        <span class="text-5xl sm:text-6xl">🏆</span>
                    </div>
                    
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-800 mb-3 sm:mb-4 text-balance">Selamat!</h2>
                    <p class="text-lg sm:text-2xl text-gray-500 mb-5 sm:mb-8 text-pretty">Kamu telah menyelesaikan semua tantangan Puzzle!</p>
                    
                    <div class="bg-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl shadow-xl border-4 border-yellow-200 max-w-md mx-auto mb-5 sm:mb-8">
                        <p class="text-base sm:text-lg font-bold text-gray-800 mb-1 sm:mb-2">Total XP Diperoleh:</p>
                        <p class="text-4xl sm:text-5xl font-black text-yellow-500">+500 XP</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-center gap-2 sm:gap-4">
                        <a href="{{ route('games.index') }}" class="px-6 sm:px-8 py-3 sm:py-4 rounded-xl bg-blue-500 text-white font-bold hover:bg-blue-600 shadow-lg transform hover:scale-[1.02] sm:hover:scale-105 transition-all w-full sm:w-auto touch-target min-h-[48px] text-sm sm:text-base">
                            Kembali ke Menu Game
                        </a>
                        <button @click="startLevel(1); isGameComplete = false;" class="px-6 sm:px-8 py-3 sm:py-4 rounded-xl bg-gray-100 text-gray-800 font-bold hover:bg-gray-200 shadow-lg w-full sm:w-auto touch-target min-h-[48px] text-sm sm:text-base">
                            Main Lagi
                        </button>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="mt-5 sm:mt-8 p-3 sm:p-4 bg-blue-50 rounded-xl border border-blue-100" x-show="!isComplete">
                    <h4 class="font-bold text-blue-800 mb-1 sm:mb-2 text-sm sm:text-base">Cara Bermain:</h4>
                    <p class="text-blue-600 text-xs sm:text-sm text-pretty">Klik satu kepingan, lalu klik kepingan lain untuk menukar posisinya. Susun hingga gambar menjadi utuh!</p>
                </div>

                <div class="mt-4 sm:mt-6 flex justify-center" x-show="!isComplete">
                     <button @click="exitGame" class="px-5 sm:px-8 py-2.5 sm:py-3 rounded-xl bg-gray-100 text-gray-800 font-bold hover:bg-gray-200 shadow-sm border border-gray-200 w-full sm:w-auto touch-target min-h-[44px] text-sm sm:text-base">
                        Menu Utama
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Exit Summary Modal -->
        <div x-show="showExitModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;" x-transition.opacity>
            <div class="bg-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl shadow-2xl max-w-md w-full mx-4 text-center animate-fade-in-up relative">
                <!-- Close Button -->
                <button @click="showExitModal = false" class="absolute top-3 right-3 sm:top-4 sm:right-4 text-gray-400 hover:text-gray-600 transition-colors touch-target min-h-[40px] min-w-[40px] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 sm:mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                    <span class="text-3xl sm:text-4xl">👋</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-black text-gray-900 mb-1 sm:mb-2 text-balance">Permainan Berakhir</h3>
                <p class="text-gray-600 mb-4 sm:mb-6 text-sm sm:text-base text-pretty">Terima kasih sudah bermain! Berikut pencapaianmu sesi ini:</p>
                
                <div class="bg-yellow-50 p-4 sm:p-6 rounded-xl sm:rounded-2xl mb-5 sm:mb-8 border-2 border-yellow-200 transform hover:scale-[1.02] sm:hover:scale-105 transition-transform">
                    <span class="block text-xs sm:text-sm text-yellow-600 font-bold uppercase tracking-wider mb-0.5 sm:mb-1">Total XP Diperoleh</span>
                    <span class="block text-3xl sm:text-5xl font-black text-yellow-500" x-text="'+' + sessionXp + ' XP'"></span>
                </div>
                
                <button @click="confirmExit" class="w-full py-3 sm:py-4 rounded-xl font-bold hover:opacity-90 transition-all shadow-lg hover:shadow-xl transform active:scale-95 touch-target min-h-[48px] text-sm sm:text-base" style="background-color: #1F2937; color: white;">
                    Lanjut ke Menu Utama
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
