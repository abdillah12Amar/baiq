<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center">
                <span class="mr-2">🧩</span> Puzzle Susun Momen
            </h2>
            <button @click="exitGame" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Utama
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

    <div class="py-12" x-data="puzzleGame()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-xl p-8 border-4 border-red-200">
                
                <!-- Header Info -->
                <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800" x-text="levels[level-1].name"></h3>
                        <p class="text-gray-500">Level <span x-text="level"></span> - <span x-text="gridSize*gridSize"></span> Keping</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 text-red-500 px-4 py-2 rounded-xl font-bold">
                            Langkah: <span x-text="moves"></span>
                        </div>
                        <button @click="shuffle" class="bg-gray-100 text-gray-800 px-4 py-2 rounded-xl font-bold hover:bg-gray-200" x-show="!isComplete">
                            Acak Ulang
                        </button>
                    </div>
                </div>

                <!-- Puzzle Grid -->
                <div class="relative w-full max-w-[500px] h-[300px] md:h-[500px] mx-auto bg-gray-200 rounded-xl overflow-hidden shadow-inner mb-8" x-show="!isComplete" style="height: 500px;">
                    <div class="w-full h-full grid gap-1" :style="`grid-template-columns: repeat(${gridSize}, 1fr); grid-template-rows: repeat(${gridSize}, 1fr);`">
                        <!-- Using explicit loop over sorted pieces for better reliability -->
                        <template x-for="(piece, index) in pieces.sort((a,b) => a.currentPos - b.currentPos)" :key="piece.id">
                            <div class="relative w-full h-full cursor-pointer transition-all duration-200"
                                 :class="selectedPiece && selectedPiece.id === piece.id ? 'ring-4 ring-red-500 z-10 scale-95' : 'hover:opacity-90'"
                                 @click="select(piece)">
                                <div class="w-full h-full bg-gray-400 bg-no-repeat rounded-md shadow-sm border border-white/20 flex items-center justify-center text-xs text-white/50"
                                     :style="getBackgroundStyle(piece)">
                                     <!-- Fallback text/icon if image fails -->
                                     <span class="sr-only" x-text="piece.id"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Win State -->
                <div x-show="isComplete && !isGameComplete" class="text-center py-8 animate-fade-in-up">
                    <div class="w-full max-w-[400px] mx-auto mb-6 rounded-2xl overflow-hidden shadow-2xl ring-8 ring-red-200">
                        <img :src="levels[level-1].img" class="w-full h-auto">
                    </div>
                    
                    <h2 class="text-3xl font-black text-red-500 mb-4">Luar Biasa!</h2>
                    <div class="bg-red-100 p-6 rounded-2xl max-w-2xl mx-auto mb-8">
                        <p class="text-xl text-gray-800 font-medium italic">
                            "<span x-text="levels[level-1].msg"></span>"
                        </p>
                    </div>
                    
                    <div class="flex justify-center gap-4">
                        <button @click="exitGame" class="px-8 py-3 rounded-xl bg-gray-200 text-gray-900 font-bold hover:bg-gray-300 border border-gray-300">
                            Menu Utama
                        </button>
                        <button x-show="level < 4" @click="nextLevel" class="px-8 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg" style="background-color: #DC2626; color: white;">
                            Level Selanjutnya
                        </button>
                    </div>
                </div>

                <!-- All Levels Completed State -->
                <div x-show="isGameComplete" class="text-center py-8 animate-fade-in-up" style="display: none;">
                    <div class="w-32 h-32 mx-auto mb-6 bg-yellow-100 rounded-full flex items-center justify-center animate-bounce">
                        <span class="text-6xl">🏆</span>
                    </div>
                    
                    <h2 class="text-4xl font-black text-gray-800 mb-4">Selamat!</h2>
                    <p class="text-2xl text-gray-500 mb-8">Kamu telah menyelesaikan semua tantangan Puzzle!</p>
                    
                    <div class="bg-white p-8 rounded-3xl shadow-xl border-4 border-yellow-200 max-w-md mx-auto mb-8">
                        <p class="text-lg font-bold text-gray-800 mb-2">Total XP Diperoleh:</p>
                        <p class="text-5xl font-black text-yellow-500">+500 XP</p>
                    </div>

                    <div class="flex justify-center gap-4">
                        <a href="{{ route('games.index') }}" class="px-8 py-4 rounded-xl bg-blue-500 text-white font-bold hover:bg-blue-600 shadow-lg transform hover:scale-105 transition-all">
                            Kembali ke Menu Game
                        </a>
                        <button @click="startLevel(1); isGameComplete = false;" class="px-8 py-4 rounded-xl bg-gray-100 text-gray-800 font-bold hover:bg-gray-200 shadow-lg">
                            Main Lagi
                        </button>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="mt-8 p-4 bg-blue-50 rounded-xl border border-blue-100" x-show="!isComplete">
                    <h4 class="font-bold text-blue-800 mb-2">Cara Bermain:</h4>
                    <p class="text-blue-600 text-sm">Klik satu kepingan, lalu klik kepingan lain untuk menukar posisinya. Susun hingga gambar menjadi utuh!</p>
                </div>

                <div class="mt-6 flex justify-center" x-show="!isComplete">
                     <button @click="exitGame" class="px-8 py-3 rounded-xl bg-gray-100 text-gray-800 font-bold hover:bg-gray-200 shadow-sm border border-gray-200">
                        Menu Utama
                    </button>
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
                <h3 class="text-2xl font-black text-gray-900 mb-2">Permainan Berakhir</h3>
                <p class="text-gray-600 mb-6">Terima kasih sudah bermain! Berikut pencapaianmu sesi ini:</p>
                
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
</x-app-layout>
