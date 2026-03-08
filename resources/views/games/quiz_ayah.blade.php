<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">👨‍👧</span> Kuis Ayah
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Game
            </a>
        </div>
    </x-slot>

    <script>
        function quizData() {
            return {
                index: 0,
                selected: null,
                score: 0,
                finished: false,
                sessionXp: 0,
                savedScore: 0,
                showExitModal: false,
                questions: [
                    {q: 'Apa peran utama Ayah dalam menjaga kesehatan mental remaja?', a: ['Memberi uang saku yang banyak.', 'Menjadi pendengar yang aman dan pemberi dukungan emosional.', 'Memberi kebebasan tanpa batas.', 'Menuntut nilai akademik yang sempurna.'], k: 1},
                    {q: 'Anak remaja Anda mulai tertutup. Langkah awal yang sebaiknya Ayah ambil adalah...', a: ['Menggeledah kamarnya diam-diam.', 'Memaksa anak bicara sekarang juga.', 'Membangun kembali kepercayaan dengan kegiatan santai bersama.', 'Membiarkannya sampai dia sadar sendiri.'], k: 2},
                    {q: 'Dalam pola asuh demokratis, Ayah sebaiknya...', a: ['Memberi ruang diskusi namun tetap menetapkan batasan yang jelas.', 'Mengatur semua jadwal anak secara detail.', 'Menyerahkan semua urusan pada Ibu.', 'Selalu menyetujui keinginan anak tanpa syarat.'], k: 0},
                    {q: 'Bagaimana cara Ayah mengapresiasi anak agar mentalnya positif?', a: ['Memberi hadiah mewah setiap hari.', 'Membandingkannya dengan anak tetangga yang lebih sukses.', 'Memberitahu bahwa dia harus jadi yang terbaik di dunia.', 'Memuji proses dan usahanya, bukan hanya hasil akhirnya.'], k: 3},
                    {q: 'Saat anak remaja membuat kesalahan, respon Ayah yang mendidik adalah...', a: ['Memberi hukuman fisik agar jera.', 'Mengabaikan anak selama satu minggu.', 'Mendiskusikan konsekuensi dan cara memperbaikinya.', 'Menertawakan kesalahannya di depan keluarga.'], k: 2},
                    {q: 'Ciri komunikasi yang efektif antara Ayah dan anak adalah...', a: ['Komunikasi satu arah (Ayah memerintah, anak patuh).', 'Hanya bicara kalau ada masalah besar saja.', 'Adanya rasa saling menghargai dan keterbukaan tanpa rasa takut.', 'Menggunakan sindiran untuk menyentil perilaku anak.'], k: 2},
                    {q: 'Ayah yang terlibat (involved fathering) berdampak pada remaja dalam hal...', a: ['Anak memiliki kepercayaan diri dan kontrol emosi yang lebih baik.', 'Anak menjadi lebih manja.', 'Anak tidak perlu belajar mandiri.', 'Anak menjadi takut pada figur laki-laki.'], k: 0},
                    {q: 'Menghargai privasi remaja berarti...', a: ['Tidak peduli sama sekali dengan teman-temannya.', 'Mengetuk pintu sebelum masuk kamarnya dan tidak membaca HP-nya tanpa izin.', 'Membiarkan anak pulang jam berapa pun dia mau.', 'Memberikan kunci rumah sepenuhnya kepada anak.'], k: 1},
                    {q: 'Cara Ayah mengajarkan manajemen stres pada anak adalah...', a: ['Melarang anak mengeluh.', 'Menyuruh anak tidur terus.', 'Memberi contoh cara mengelola emosi saat Ayah sendiri menghadapi masalah.', 'Membelikan gadget terbaru agar anak senang.'], k: 2},
                    {q: 'Apa yang dimaksud dengan "Quality Time" bagi Ayah dan anak?', a: ['Duduk di ruangan yang sama tapi masing-masing main HP.', 'Melakukan aktivitas bersama yang melibatkan interaksi dan obrolan bermakna.', 'Pergi ke mall tapi Ayah sibuk menelepon klien kerja.', 'Menonton TV bersama tanpa bicara satu kata pun.'], k: 1},
                    {q: 'Anak remaja ingin mencoba hobi baru yang Ayah kurang setujui. Sikap bijak Ayah?', a: ['Langsung melarang tanpa alasan.', 'Mencoba memahami minat tersebut dan mendampingi arah positifnya.', 'Menertawakan hobi tersebut sebagai hal sia-sia.', 'Membiarkan tanpa peduli keamanannya.'], k: 1},
                    {q: 'Cara mengajari anak tanggung jawab keuangan adalah...', a: ['Memberi uang tanpa batas.', 'Selalu menolak memberikan uang.', 'Membelikan semua kemauan anak seketika.', 'Memberi uang saku tetap dan mengajarkan cara mengaturnya (menabung).'], k: 3},
                    {q: 'Jika Ayah sedang marah karena masalah kerja, sikap terbaik di depan anak adalah...', a: ['Melampiaskan amarah kepada anak.', 'Mengatakan butuh waktu sendiri sejenak untuk menenangkan diri.', 'Pura-pura tidak marah tapi bersikap kasar.', 'Menyalahkan anak atas stres yang dialami.'], k: 1},
                    {q: 'Mendukung kesehatan mental anak bisa dilakukan Ayah dengan cara...', a: ['Memaksa anak selalu terlihat kuat.', 'Mengabaikan kesedihan anak.', 'Menciptakan suasana rumah yang hangat dan saling mendukung.', 'Menyuruh anak menyelesaikan masalahnya sendiri tanpa bantuan.'], k: 2},
                    {q: 'Ayah yang baik adalah Ayah yang mampu menjadi...', a: ['Bos di dalam rumah.', 'Sumber uang saja.', 'Role model (teladan) yang baik dalam perilaku sehari-hari.', 'Penegak hukum yang ditakuti.'], k: 2},
                    {q: 'Menghadapi remaja yang mulai aktif di media sosial, Ayah sebaiknya...', a: ['Memberikan edukasi tentang keamanan digital dan etika online.', 'Melarang total penggunaan internet.', 'Membiarkan tanpa pengawasan sama sekali.', 'Meminta password semua akun anak untuk dipantau tiap jam.'], k: 0},
                    {q: 'Cara Ayah mengatasi perbedaan pendapat dengan anak remaja adalah...', a: ['Menggunakan kalimat "Pokoknya Ayah benar!".', 'Mencari jalan tengah (kompromi) yang bisa diterima kedua belah pihak.', 'Menghentikan pembicaraan secara paksa.', 'Mendiamkan anak sampai dia meminta maaf duluan.'], k: 1},
                    {q: 'Anak remaja merasa Ayah tidak sayang padanya. Tindakan Ayah?', a: ['Memarahinya karena dianggap tidak bersyukur.', 'Membeli hadiah mahal sebagai ganti kasih sayang.', 'Lebih sering menunjukkan kasih sayang lewat kata-kata dan perbuatan.', 'Menganggap itu hanya perasaan emosional remaja saja.'], k: 2},
                    {q: 'Tujuan utama parenting Ayah pada remaja adalah...', a: ['Membuat anak menjadi fotokopi diri Ayah.', 'Mengantarkan anak menjadi pribadi yang mandiri, tangguh, dan beretika.', 'Supaya anak bisa mencari uang sebanyak mungkin.', 'Agar anak selalu bergantung pada Ayah selamanya.'], k: 1},
                    {q: 'Apa yang harus Ayah lakukan jika anak remaja melakukan bullying?', a: ['Membelanya habis-habisan di sekolah.', 'Bertanggung jawab, meminta anak minta maaf, dan mencari akar penyebab perilakunya.', 'Menertawakannya karena anak dianggap berani.', 'Mengusir anak dari rumah.'], k: 1}
                ],
                shuffle(arr) {
                    for (let i = arr.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [arr[i], arr[j]] = [arr[j], arr[i]];
                    }
                    return arr;
                },
                randomize() {
                    this.questions = this.questions.map(q => {
                        const opts = q.a.map((text, i) => ({ text, correct: i === q.k }));
                        this.shuffle(opts);
                        return { q: q.q, a: opts.map(o => o.text), k: opts.findIndex(o => o.correct) };
                    });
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
                            game: 'Quiz Ayah'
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
            <div class="bg-white rounded-[2rem] shadow-xl p-8 border-4 border-accent-yellow/20">
                <div class="flex items-center justify-between mb-6">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-accent-yellow/10 text-accent-yellow font-bold">Soal <span class="ml-2" x-text="index + 1"></span>/<span x-text="questions.length"></span></div>
                    <div class="w-40 h-3 bg-ui-soft rounded-full overflow-hidden">
                        <div class="h-3 bg-gradient-to-r from-accent-yellow to-orange-400 rounded-full" :style="'width:' + ((index+1)/questions.length*100) + '%'"></div>
                    </div>
                </div>

                <div x-show="!finished">
                        <h3 class="text-2xl font-extrabold text-ui-dark mb-6" x-text="questions[index].q"></h3>
                        <div class="grid grid-cols-1 gap-4">
                            <template x-for="(opt, i) in questions[index].a" :key="i">
                                <button @click="choose(i)" :class="selected===i ? 'ring-2 ring-accent-yellow scale-[1.01]' : ''" class="text-left bg-white border-2 border-gray-200 rounded-2xl p-5 hover:border-accent-yellow hover:bg-yellow-50 transition-all">
                                    <div class="flex items-center">
                                        <span class="font-bold text-accent-yellow mr-3" x-text="String.fromCharCode(65+i) + '.'"></span>
                                        <span class="text-ui-dark" x-text="opt"></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                        <div class="mt-8 flex justify-between">
                            <button @click="exitGame" class="px-6 py-3 rounded-xl bg-ui-soft text-ui-dark font-bold hover:bg-gray-200">Menu Utama</button>
                            <button @click="next" class="px-8 py-3 rounded-xl bg-accent-yellow text-ui-dark font-bold hover:bg-yellow-300 shadow-lg">Selanjutnya</button>
                        </div>
                </div>

                <div x-show="finished" class="space-y-6">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto rounded-full bg-accent-yellow/10 flex items-center justify-center">
                            <span class="text-4xl">🏆</span>
                        </div>
                        <h3 class="text-3xl font-extrabold text-ui-dark mt-3">Rekap Kuis</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="rounded-2xl border border-gray-100 p-6 bg-yellow-50 text-center">
                            <div class="text-sm font-bold text-yellow-700 mb-1">Benar</div>
                            <div class="text-3xl font-black text-yellow-600" x-text="score"></div>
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
                    <p class="text-center text-ui-muted">Luar biasa! Teruslah menjadi Ayah yang hebat.</p>
                    <div class="flex justify-center gap-4">
                        <button @click="restart" class="px-8 py-3 rounded-xl bg-ui-soft text-ui-dark font-bold hover:bg-gray-200 shadow-lg">Ulangi Kuis</button>
                        <a href="{{ route('games.index') }}" class="px-8 py-3 rounded-xl bg-accent-yellow text-ui-dark font-bold hover:bg-yellow-300 shadow-lg">Menu Utama</a>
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
