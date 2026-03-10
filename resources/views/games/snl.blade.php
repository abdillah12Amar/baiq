<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">🐍</span> Ular Tangga
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Game
            </a>
        </div>
    </x-slot>

    <script>
        function snlGame() {
            return {
                size: 6,
                position: 1,
                dice: 0,
                diceFace: 1,
                rolling: false,
                message: '',
                boardNote: '',
                boardEmoji: '',
                boardTile: 1,
                finished: false,
                sessionXp: 0,
                // Peta 6x6 (36 kotak)
                snakes: { 35: 15, 34: 12, 29: 9, 27: 5 },
                ladders: { 3: 22, 6: 17, 11: 26, 20: 32 },
                // Ikon per kotak (contoh: kotak 1 menampilkan logo GenRe)
                tileIcons: {
                    // Pakai path relatif agar tidak tergantung APP_URL
                    1: '/images/logo-genre'
                },
                // Emoji fallback per kotak (ditampilkan jika tidak ada gambar)
                tileEmojis: {
                    2: '👋',   // melambaikan tangan
                    3: '❤️',  // hati
                    4: '❓',   // tanda tanya
                    5: '🧑‍💼', // pria rapi
                    6: '🤝',   // salaman
                    7: '😴',   // tidur
                    8: '👨‍👧', // ayah dan anak
                    9: '📄',   // dokumen
                    10: '🫶',  // dua tangan love
                    11: '👥',  // berkumpul
                    12: '👨🍎', // ayah beri buah (approx)
                    13: '🧑‍⚕️', // dokter
                    14: '⚕️',   // peringatan medis
                    15: '🧬',   // reproduksi
                    16: '🧑',   // remaja (approx)
                    17: '📱',   // memegang hp
                    18: '📄',   // dokumen
                    19: '👛',   // dompet kosong (approx)
                    20: '⛔',   // tanda larangan
                    21: '📱',   // ikon hp
                    22: '📄',   // ikon kertas
                    23: '🩸',   // air/pembalut (approx)
                    24: '👥',   // PIK remaja (kelompok)
                    25: '🎓',   // toga wisuda
                    26: '📄',   // kertas
                    27: '⏩',   // panah meluncur ke depan
                    28: '⏪',   // panah ke belakang
                    29: '👫',   // pasangan bahagia
                    30: '📄',   // kertas
                    31: '💰',   // tabungan (approx bag of money)
                    32: '👨‍👧', // ayah anak
                    33: '📄',   // kertas
                    34: '⬇️',   // panah (turun)
                    35: '👨‍👩‍👧', // foto ayah ibu (keluarga)
                    36: '🏆'    // piala emas
                },
                tileNotes: [
                    null,
                    'START',
                    'Perkenalan Diri',
                    'GATI: Kasih Sayang',
                    'Kuis GATI: Peran Ayah',
                    'Ikon Pria (Gender)',
                    'Makna Salam GenRe',
                    'Istirahat Cukup',
                    'GATI: Ayah Pelindung',
                    'Kasus 1 (Masalah Remaja)',
                    'Cinta dan Kasih Sayang',
                    'Salam GenRe (Kelompok)',
                    'GATI: Ayah & Gizi',
                    'Layanan Kesehatan',
                    'IMS (Infeksi Menular)',
                    'Kesehatan Reproduksi',
                    'PUP (Usia Nikah)',
                    'Literasi Digital',
                    'Kasus 2',
                    'Dampak Nikah Dini',
                    'Bahaya Napza',
                    'Kuis GATI: Ayah Tangguh',
                    'Kasus 3',
                    'Menstruasi / Kebersihan',
                    'PIK R/M',
                    'Perencanaan Karier',
                    'Kasus 4',
                    'Maju 3 Langkah',
                    'Kontrasepsi (KB)',
                    'Manfaat Nikah Matang',
                    'Kasus 5',
                    'Literasi Keuangan',
                    'GATI: Komunikasi Ayah',
                    'Kasus 6',
                    'Mundur Langkah',
                    'Keluarga GATI',
                    'FINISH'
                ],
                init() {
                    this.boardNote = this.tileNotes[this.position] || '';
                    this.boardEmoji = this.tileEmojis[this.position] || '';
                    this.boardTile = this.position;
                },

                roll() {
                    if (this.finished || this.rolling) return;
                    this.rolling = true;
                    let ticks = 0;
                    const finalVal = Math.floor(Math.random() * 6) + 1;
                    const timer = setInterval(() => {
                        this.diceFace = (this.diceFace % 6) + 1;
                        ticks++;
                    }, 90);
                    setTimeout(() => {
                        clearInterval(timer);
                        this.dice = finalVal;
                        this.diceFace = finalVal;
                        this.rolling = false;
                        this.moveStepByStep(finalVal);
                    }, 1000);
                },

                moveStepByStep(steps) {
                    const end = this.size * this.size;
                    if (this.position + steps > end) {
                        this.message = 'Lemparan melewati tujuan.';
                        return;
                    }
                    this.message = 'Melangkah ' + steps + ' kotak...';
                    let remain = steps;
                    const tick = setInterval(() => {
                        this.position++;
                        remain--;
                        this.boardNote = this.tileNotes[this.position] || '';
                        this.boardEmoji = this.tileEmojis[this.position] || '';
                        this.boardTile = this.position;
                        if (remain <= 0) {
                            clearInterval(tick);
                            if (this.ladders[this.position]) {
                                this.message = 'Naik tangga!';
                                this.position = this.ladders[this.position];
                            } else if (this.snakes[this.position]) {
                                this.message = 'Digigit ular!';
                                this.position = this.snakes[this.position];
                            } else {
                                this.message = '';
                            }
                            this.boardNote = this.tileNotes[this.position] || '';
                            this.boardEmoji = this.tileEmojis[this.position] || '';
                            this.boardTile = this.position;
                            if (this.position === end) {
                                this.finished = true;
                                this.saveXp(200);
                            }
                        }
                    }, 180);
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
                            game: 'Ular Tangga'
                        })
                    }).then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    }).then(data => {
                        this.sessionXp += amount;
                    }).catch(() => {});
                },

                cells() {
                    const total = this.size * this.size;
                    const rows = [];
                    let row = [];
                    for (let i = total; i >= 1; i--) {
                        row.push(i);
                        if (row.length === this.size) {
                            const rowIndex = Math.floor((total - i) / this.size);
                            if (rowIndex % 2 === 1) row.reverse();
                            rows.push(row);
                            row = [];
                        }
                    }
                    return rows.flat();
                },

                isPlayerCell(n) {
                    return n === this.position;
                },

                tileStyle(n) {
                    const hue = (n * 27) % 360;
                    const bg = `linear-gradient(135deg, hsl(${hue} 90% 96%), hsl(${hue} 90% 92%))`;
                    return `background: ${bg}; border-color: hsl(${hue} 50% 85%);`;
                }
            }
        }
    </script>

    <div class="py-12" x-data="snlGame()" x-init="init()">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-xl p-8 border-4 border-green-200 relative">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800">Papan Permainan</h3>
                        <p class="text-gray-500">Capai kotak <span x-text="size*size"></span> untuk menang.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-4 py-2 rounded-xl bg-yellow-100 font-bold text-yellow-700">Posisi: <span x-text="position"></span></div>
                        <div class="px-4 py-2 rounded-xl bg-blue-100 font-bold text-blue-700">Dadu: <span x-text="dice || diceFace"></span></div>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-[680px]">
                    <div class="relative grid gap-1 mb-4" :style="`grid-template-columns: repeat(${size}, 1fr); grid-template-rows: repeat(${size}, 1fr); height: 720px;`">
                        <!-- Overlay dadu global agar selalu di atas grid -->
                        <div class="fixed top-28 left-1/2 -translate-x-1/2 z-[9999] pointer-events-none"
                             x-show="rolling" x-transition.opacity.duration.150ms>
                            <div class="w-16 h-16 rounded-2xl shadow-xl flex items-center justify-center text-3xl font-black text-white animate-[spin_0.6s_linear_infinite]"
                                 style="background: linear-gradient(135deg,#f59e0b,#ef4444);">
                                <span x-text="['⚀','⚁','⚂','⚃','⚄','⚅'][diceFace-1]"></span>
                            </div>
                        </div>
                        <template x-for="n in cells()" :key="n">
                            <div class="relative rounded-lg border flex items-center justify-center shadow-sm overflow-hidden" :style="tileStyle(n)">
                                <span class="absolute top-1 left-1 text-[10px] md:text-xs text-gray-300 font-bold" x-text="n"></span>
                                <!-- Ikon per kotak (jika ada) -->
                                <img x-show="tileIcons[n]" :src="tileIcons[n] + '.png?v=1'" alt="ikon kotak"
                                     class="absolute inset-0 m-auto w-[85%] h-[85%] object-contain opacity-90 z-0 pointer-events-none"
                                     onerror="if(!this.dataset.fbk){this.dataset.fbk='jpg';this.src=this.src.replace('.png','\.jpg');}else if(!this.dataset.fbk2){this.dataset.fbk2='jpeg';this.src=this.src.replace('.jpg','\.jpeg');}else{this.style.display='none';}" />
                                <!-- Emoji fallback jika tidak ada gambar -->
                                <div x-show="!tileIcons[n] && tileEmojis[n]" class="absolute inset-0 flex items-center justify-center z-0 pointer-events-none">
                                    <span class="text-4xl md:text-6xl select-none" x-text="tileEmojis[n]"></span>
                                </div>
                                <template x-if="isPlayerCell(n)">
                                    <div class="absolute inset-0 flex items-center justify-center z-[200] pointer-events-none">
                                        <div class="w-6 h-6 md:w-8 md:h-8 rounded-full border-2 border-white shadow-[0_0_0_3px_rgba(255,255,255,0.6)] drop-shadow-lg"
                                             :style="`background: radial-gradient(circle at 30% 30%, #34d399, #059669)`"></div>
                                    </div>
                                </template>
                                <template x-if="ladders[n]">
                                    <div class="absolute bottom-1 right-1 text-green-600 text-sm md:text-base drop-shadow">⬆️</div>
                                </template>
                                <template x-if="snakes[n]">
                                    <div class="absolute bottom-1 right-1 text-rose-500 text-sm md:text-base drop-shadow">⬇️</div>
                                </template>
                            </div>
                        </template>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-600 mb-6">
                        <div class="flex items-center gap-2 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span> Posisi Pemain</div>
                        <div class="flex items-center gap-2 bg-green-50 px-3 py-1 rounded-full border border-green-200"><span class="text-green-600">⬆️</span> Tangga</div>
                        <div class="flex items-center gap-2 bg-rose-50 px-3 py-1 rounded-full border border-rose-200"><span class="text-rose-500">⬇️</span> Ular</div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-gray-700 font-semibold min-h-[24px]" x-text="message"></div>
                    <div class="flex items-center gap-3">
                        <!-- Selalu tampil: Menu Game berwarna -->
                        <a href="{{ route('games.index') }}"
                           class="px-6 py-3 rounded-xl font-bold shadow inline-flex items-center"
                           style="background: linear-gradient(90deg,#4f46e5 0%,#7c3aed 100%); color: #ffffff; border: 1px solid #4338ca;">
                           Menu Game
                        </a>

                        <button @click="roll" x-show="!finished"
                                class="px-6 py-3 rounded-xl font-bold shadow"
                                style="background: linear-gradient(90deg,#10b981 0%,#059669 100%); color: #ffffff; border: 1px solid #047857;">
                            Lempar Dadu
                        </button>
                        <template x-if="finished">
                            <div class="flex items-center gap-3">
                                <div class="px-4 py-2 rounded-xl bg-yellow-100 text-yellow-700 font-bold ring-1 ring-yellow-200">+200 XP</div>
                                <button @click="position=1; dice=0; finished=false; message='';"
                                        class="px-6 py-3 rounded-xl font-bold shadow"
                                        style="background: linear-gradient(90deg,#0ea5e9 0%,#2563eb 100%); color: #ffffff; border: 1px solid #1e40af;">
                                    Main Lagi
                                </button>
                                <!-- Tampilkan juga untuk layar kecil -->
                                <a href="{{ route('games.index') }}"
                                   class="px-6 py-3 rounded-xl font-bold shadow md:hidden inline-flex items-center"
                                   style="background: linear-gradient(90deg,#4f46e5 0%,#7c3aed 100%); color: #ffffff; border: 1px solid #4338ca;">
                                   Menu Game
                                </a>
                            </div>
                        </template>
                    </div>
                    <!-- Panel Pesan Kotak -->
                    <div class="w-full md:w-80 mt-4 md:mt-0">
                        <div class="rounded-2xl p-4 shadow-lg border border-gray-200 bg-white w-full flex items-center gap-4">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center rounded-lg bg-gray-100 text-gray-700 text-sm font-bold px-2.5 py-1.5">#<span x-text="boardTile"></span></span>
                                <span class="text-4xl md:text-5xl leading-none select-none" x-text="boardEmoji"></span>
                            </div>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-gray-400 mb-1">Pesan Kotak</div>
                                <div class="text-lg md:text-2xl font-extrabold text-gray-800 min-h-[1.5rem] leading-snug" x-text="boardNote"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
