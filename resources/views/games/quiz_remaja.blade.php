<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">🧠</span> Kuis Remaja
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Game
            </a>
        </div>
    </x-slot>

    <script>
        window.quizData = function () {
            return {
                index: 0,
                selected: null,
                score: 0,
                finished: false,
                sessionXp: 0,
                savedScore: 0,
                showExitModal: false,
                questions: [
                    {q: 'Apa langkah pertama yang sebaiknya dilakukan saat merasa stres berat karena tugas sekolah?', a: ['Berhenti sekolah sekalian.', 'Memendam perasaan sampai marah-marah sendiri.', 'Mengambil waktu istirahat sejenak dan mengatur ulang jadwal.', 'Menyalahkan guru yang memberi tugas.'], k: 2},
                    {q: 'Melihat teman diejek secara fisik (body shaming) di depan umum, sikap yang benar adalah...', a: ['Menegur pelaku dengan sopan atau menemani korban agar tidak merasa sendiri.', 'Ikut tertawa agar dianggap seru.', 'Diam saja karena bukan urusan kita.', 'Memvideokan kejadian tersebut untuk viral.'], k: 0},
                    {q: 'Salah satu tanda seseorang mengalami gangguan kesehatan mental adalah...', a: ['Suka makan makanan pedas.', 'Sering membaca buku di perpustakaan.', 'Selalu ingin belajar hal baru.', 'Perubahan suasana hati yang drastis dan kehilangan minat pada hobi.'], k: 3},
                    {q: 'Apa itu \"Cyber Bullying\"?', a: ['Bermain game online bersama teman.', 'Belajar kelompok secara virtual.', 'Tindakan mengintimidasi atau mengejek orang lain melalui media sosial.', 'Mengirim pesan semangat kepada teman.'], k: 2},
                    {q: 'Jika kamu merasa cemas berlebihan secara terus-menerus, sebaiknya kamu...', a: ['Mencari obat penenang sendiri tanpa resep.', 'Bercerita kepada orang tua atau guru BK yang dipercaya.', 'Menjauhi semua orang selamanya.', 'Pura-pura merasa baik-baik saja.'], k: 1},
                    {q: 'Bullying verbal contohnya adalah...', a: ['Memukul bahu teman.', 'Mengajak teman makan siang bersama.', 'Memanggil teman dengan sebutan yang menghina.', 'Meminjamkan alat tulis.'], k: 2},
                    {q: 'Menghargai diri sendiri (Self-Love) penting karena...', a: ['Menjaga kestabilan emosi dan kesehatan mental kita.', 'Supaya kita tidak perlu belajar lagi.', 'Membuat kita merasa lebih hebat dari orang lain.', 'Agar orang lain takut kepada kita.'], k: 0},
                    {q: 'Menyebarkan rumor atau hoaks tentang teman termasuk jenis bullying...', a: ['Fisik.', 'Digital.', 'Verbal.', 'Relasional/Sosial.'], k: 3},
                    {q: 'Cara terbaik menghadapi kegagalan agar mental tetap sehat adalah...', a: ['Menyesali keadaan seumur hidup.', 'Menjadikannya pelajaran untuk mencoba lagi dengan cara berbeda.', 'Menyalahkan nasib buruk.', 'Langsung menyerah dan tidak mau mencoba lagi.'], k: 1},
                    {q: 'Apa dampak jangka panjang bagi korban bullying?', a: ['Menjadi lebih populer.', 'Menjadi lebih kuat secara instan.', 'Mengalami trauma, kecemasan, dan penurunan prestasi.', 'Tidak ada dampak sama sekali.'], k: 2},
                    {q: 'Apa yang harus dilakukan jika kamu merasa menjadi korban bullying namun takut melapor?', a: ['Keluar dari sekolah secara diam-diam.', 'Membawa teman-teman untuk membalas dendam.', 'Membiarkannya sampai pelaku bosan sendiri.', 'Menulis pesan atau surat kepada guru/orang tua jika sulit bicara langsung.'], k: 3},
                    {q: 'Melihat teman yang tiba-tiba menarik diri dari pergaulan, sikap empati kita adalah...', a: ['Menyapa dengan hangat dan bertanya \"Apakah kamu baik-baik saja?\".', 'Menghakimi dia sombong.', 'Ikut menjauhinya agar tidak ikut stres.', 'Menjadikannya bahan gosip di sekolah.'], k: 0},
                    {q: 'Stres akibat ekspektasi nilai yang tinggi bisa diredakan dengan...', a: ['Tidak belajar sama sekali.', 'Menyontek saat ujian agar nilai tetap bagus.', 'Marah-marah kepada orang tua yang menuntut.', 'Fokus pada usaha maksimal dan tidak membandingkan diri dengan orang lain.'], k: 3},
                    {q: 'Identitas diri yang sehat pada remaja dibangun dengan cara...', a: ['Mengikuti semua gaya yang sedang viral tanpa pikir panjang.', 'Berusaha menjadi orang lain agar disukai banyak orang.', 'Mengenali kelebihan dan kekurangan diri sendiri dengan jujur.', 'Menolak semua nasihat orang tua.'], k: 2},
                    {q: 'Bullying sosial contohnya adalah...', a: ['Memukul atau menendang.', 'Memuji prestasi teman.', 'Menyebarkan rumor jahat atau mengucilkan teman dari grup.', 'Memberikan hadiah ulang tahun.'], k: 2},
                    {q: 'Tanda stres fisik yang sering muncul pada remaja adalah...', a: ['Merasa sangat lapar setiap jam.', 'Tubuh terasa sangat bugar setiap saat.', 'Sakit kepala, sulit tidur, atau sakit perut sebelum ujian.', 'Rambut berubah warna menjadi putih.'], k: 2},
                    {q: 'Menjaga privasi di dunia maya penting untuk kesehatan mental agar...', a: ['Terhindar dari pelecehan atau perundungan digital.', 'Bisa membohongi orang lain dengan mudah.', 'Bisa melihat semua akun orang lain tanpa ketahuan.', 'Menjadi orang yang paling misterius.'], k: 0},
                    {q: 'Apa itu ketangguhan (resilience)?', a: ['Kekuatan otot untuk berkelahi.', 'Kemampuan untuk bangkit kembali setelah mengalami kegagalan/masalah.', 'Sikap keras kepala yang tidak mau kalah.', 'Selalu merasa paling benar.'], k: 1},
                    {q: 'Jika kamu menjadi saksi bullying, peran \"bystander\" yang baik adalah...', a: ['Mendukung pelaku agar tidak jadi sasaran berikutnya.', 'Mengabadikan foto dan menyebarkannya.', 'Melaporkan kejadian tersebut kepada pihak berwenang (guru/staf).', 'Berlari menjauh dan tidak peduli.'], k: 2},
                    {q: 'Self-harm bukan solusi karena...', a: ['Hanya akan membuang-buang waktu.', 'Membuat orang lain jadi benci pada kita.', 'Hanya boleh dilakukan orang dewasa.', 'Tidak menyelesaikan masalah utama dan justru membahayakan nyawa.'], k: 3}
                ],
                shuffle(arr) {
                    for (let i = arr.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [arr[i], arr[j]] = [arr[j], arr[i]];
                    }
                    return arr;
                },
                randomize() {
                    // acak urutan opsi per soal
                    this.questions = this.questions.map(q => {
                        const opts = q.a.map((text, i) => ({ text, correct: i === q.k }));
                        this.shuffle(opts);
                        return {
                            q: q.q,
                            a: opts.map(o => o.text),
                            k: opts.findIndex(o => o.correct)
                        };
                    });
                    // acak urutan soal
                    this.shuffle(this.questions);
                },
                init() { this.randomize() },
                choose(i) { this.selected = i },
                saveXp(amount) {
                    return fetch('{{ route('games.complete') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            xp: amount,
                            game: 'Quiz Remaja'
                        })
                    }).then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                      .then(data => {
                          this.sessionXp += amount;
                          console.log(data.message);
                          const notification = document.createElement('div');
                          notification.className = 'fixed top-4 right-4 bg-yellow-400 text-black px-6 py-3 rounded-xl shadow-lg font-bold z-50 animate-bounce';
                          notification.innerHTML = `⭐ +${amount} XP!`;
                          document.body.appendChild(notification);
                          setTimeout(() => notification.remove(), 3000);
                      })
                      .catch(err => {
                          console.error('XP Error:', err);
                          alert('Maaf, Gagal menyimpan XP. Cek koneksi internet Anda!');
                      });
                },
                exitGame() {
                    let newScore = this.score - this.savedScore;
                    if (newScore > 0) {
                        this.saveXp(newScore * 10).then(() => {
                            this.savedScore = this.score;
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
                next() {
                    if (this.selected === null) return
                    if (this.selected === this.questions[this.index].k) this.score++
                    this.selected = null
                    if (this.index < this.questions.length - 1) { 
                        this.index++ 
                    } else { 
                        this.finished = true;
                        if (this.score > 0) {
                            this.saveXp(this.score * 10);
                        }
                    }
                },
                restart() { this.index = 0; this.selected = null; this.score = 0; this.finished = false }
            }
        }
    </script>
    <div class="py-12" x-data="quizData()" x-init="init()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-xl p-8 border-4 border-accent-purple/20">
                <div class="flex items-center justify-between mb-6">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-accent-purple/10 text-accent-purple font-bold">Soal <span class="ml-2" x-text="index + 1"></span>/<span x-text="questions.length"></span></div>
                    <div class="w-40 h-3 bg-ui-soft rounded-full overflow-hidden">
                        <div class="h-3 bg-gradient-to-r from-primary to-accent-green rounded-full" :style="'width:' + ((index+1)/questions.length*100) + '%'"></div>
                    </div>
                </div>

                <div x-show="!finished">
                        <h3 class="text-2xl font-extrabold text-ui-dark mb-6" x-text="questions[index].q"></h3>
                        <div class="grid grid-cols-1 gap-4">
                            <template x-for="(opt, i) in questions[index].a" :key="i">
                                <button @click="choose(i)" :class="selected===i ? 'ring-2 ring-primary scale-[1.01]' : ''" class="text-left bg-white border-2 border-gray-200 rounded-2xl p-5 hover:border-primary hover:bg-primary-light transition-all">
                                    <div class="flex items-center">
                                        <span class="font-bold text-primary mr-3" x-text="String.fromCharCode(65+i) + '.'"></span>
                                        <span class="text-ui-dark" x-text="opt"></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                        <div class="mt-8 flex justify-between">
                            <button @click="exitGame" class="px-6 py-3 rounded-xl bg-ui-soft text-ui-dark font-bold hover:bg-gray-200">Menu Utama</button>
                            <button @click="next" class="px-8 py-3 rounded-xl bg-accent-purple text-white font-bold hover:bg-purple-600 shadow-lg">Selanjutnya</button>
                        </div>
                </div>

                <div x-show="finished" class="space-y-6">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto rounded-full bg-accent-green/10 flex items-center justify-center">
                            <span class="text-4xl">🏆</span>
                        </div>
                        <h3 class="text-3xl font-extrabold text-ui-dark mt-3">Rekap Kuis</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="rounded-2xl border border-gray-100 p-6 bg-green-50 text-center">
                            <div class="text-sm font-bold text-green-700 mb-1">Benar</div>
                            <div class="text-3xl font-black text-green-600" x-text="score"></div>
                        </div>
                        <div class="rounded-2xl border border-gray-100 p-6 bg-rose-50 text-center">
                            <div class="text-sm font-bold text-rose-700 mb-1">Salah</div>
                            <div class="text-3xl font-black text-rose-600" x-text="(questions.length - score)"></div>
                        </div>
                        <div class="rounded-2xl border border-gray-100 p-6 bg-indigo-50 text-center">
                            <div class="text-sm font-bold text-indigo-700 mb-1">Nilai</div>
                            <div class="text-3xl font-black text-indigo-600" x-text="Math.round((score/questions.length)*100) + ' / 100'"></div>
                        </div>
                    </div>
                    <p class="text-center text-ui-muted">Bagus! Teruskan semangat belajarmu.</p>
                    <div class="flex justify-center gap-4">
                        <button @click="restart" class="px-8 py-3 rounded-xl bg-accent-yellow text-ui-dark font-bold hover:bg-yellow-300 shadow-lg">Ulangi Kuis</button>
                        <a href="{{ route('games.index') }}" class="px-8 py-3 rounded-xl bg-primary text-white font-bold hover:bg-primary-dark shadow-lg">Menu Utama</a>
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
</x-app-layout>
