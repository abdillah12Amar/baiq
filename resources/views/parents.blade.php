<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
            <span class="mr-2">👨‍👩‍👧‍👦</span> Info & Tips Orang Tua
        </h2>
    </x-slot>

    <script>
        function parentTips() {
            return {
                selectedArticle: null,
                showModal: false,
                xpEarned: 0,
                showXpAnimation: false,
                activeTab: 'articles',
                articles: [
                    {
                        id: 1,
                        title: "Cara Menghadapi Anak Belajar Digital",
                        time: "5 menit",
                        xp: 100,
                        icon: "📱",
                        read: false,
                        intro: "Dunia digital adalah ruang belajar baru bagi remaja. Peran orang tua bukan untuk melarang total, melainkan mendampingi agar mereka tetap aman dan produktif.",
                        content: [
                            {
                                type: 'list',
                                title: 'Tips Utama',
                                items: [
                                    { title: 'Buat Kesepakatan Waktu (Screen Time)', desc: 'Diskusikan bersama anak kapan waktu untuk belajar, bermain game, dan waktu tanpa gadget (misal: saat makan malam).' },
                                    { title: 'Pahami Platform Belajar Mereka', desc: 'Coba pelajari aplikasi atau situs yang digunakan anak agar Anda bisa memberikan arahan jika mereka menemui kendala.' },
                                    { title: 'Ajarkan Etika Digital', desc: 'Ingatkan anak bahwa apa yang mereka tulis di internet memiliki dampak nyata bagi diri sendiri dan orang lain.' },
                                    { title: 'Ciptakan Area Bebas Gadget', desc: 'Tentukan area di rumah (seperti kamar tidur) yang tidak boleh ada perangkat digital agar kualitas istirahat anak terjaga.' }
                                ]
                            }
                        ]
                    },
                    {
                        id: 2,
                        title: "Mengenali Tanda-tanda Stress pada Remaja",
                        time: "3 menit",
                        xp: 75,
                        icon: "😫",
                        read: false,
                        intro: "Remaja seringkali belum bisa mengekspresikan stres dengan kata-kata. Kenali tanda fisiknya sebelum terlambat.",
                        content: [
                            {
                                type: 'list',
                                title: 'Tanda-tanda yang Perlu Diwaspadai',
                                items: [
                                    { title: 'Perubahan Pola Tidur', desc: 'Anak menjadi sulit tidur atau justru tidur berlebihan dari biasanya.' },
                                    { title: 'Menarik Diri dari Sosial', desc: 'Tiba-tiba kehilangan minat pada hobi atau enggan berkumpul dengan keluarga dan teman.' },
                                    { title: 'Keluhan Fisik Tanpa Sebab', desc: 'Sering mengeluh sakit kepala atau sakit perut yang biasanya dipicu oleh kecemasan.' },
                                    { title: 'Perubahan Emosi Drastis', desc: 'Menjadi lebih sensitif, cepat marah, atau mudah menangis karena hal-hal sepele.' }
                                ]
                            }
                        ]
                    },
                    {
                        id: 3,
                        title: "Komunikasi Efektif dengan Anak Remaja",
                        time: "7 menit",
                        xp: 150,
                        icon: "🗣️",
                        read: false,
                        intro: "Komunikasi dengan remaja membutuhkan pendekatan \"Mendengar Lebih Banyak, Menghakimi Lebih Sedikit\".",
                        content: [
                            {
                                type: 'list',
                                title: 'Langkah Komunikasi yang Baik',
                                items: [
                                    { title: 'Gunakan Kalimat "Aku"', desc: 'Alih-alih berkata "Kamu selalu telat!", cobalah "Ayah khawatir kalau kamu pulang lewat jam 9 malam."' },
                                    { title: 'Menjadi Pendengar Aktif', desc: 'Saat anak bercerita, letakkan gadget Anda, tatap matanya, dan jangan langsung memotong dengan nasihat sebelum mereka selesai.' },
                                    { title: 'Validasi Perasaan Mereka', desc: 'Hindari kalimat "Gitu aja kok nangis?". Cobalah "Ayah mengerti hal itu pasti berat buat kamu."' },
                                    { title: 'Cari Waktu yang Tepat', desc: 'Jangan memulai diskusi serius saat anak baru pulang sekolah atau sedang sangat lelah. Pilih waktu santai seperti saat berkendara bersama atau makan camilan sore.' }
                                ]
                            }
                        ]
                    }
                ],
                
                openArticle(article) {
                    this.selectedArticle = article;
                    this.showModal = true;
                },
                
                finishReading() {
                    if (!this.selectedArticle.read) {
                        this.selectedArticle.read = true;
                        this.xpEarned = this.selectedArticle.xp;
                        fetch('{{ route('games.complete') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                xp: this.xpEarned,
                                game: 'Parent Tips: ' + this.selectedArticle.title
                            })
                        }).then(res => {
                            if (!res.ok) throw new Error('Network response was not ok');
                            return res.json();
                        }).then(data => {
                            this.showXpAnimation = true;
                            setTimeout(() => {
                                this.showXpAnimation = false;
                                this.showModal = false;
                            }, 2500);
                        }).catch(err => {
                            console.error('XP Error:', err);
                            alert('Gagal menyimpan XP. Silakan coba lagi.');
                        });
                    } else {
                        this.showModal = false;
                    }
                }
            }
        }
    </script>

    <style>
        .parent-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e5e7eb;
            border-radius: 1.75rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .parent-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            border-color: #dbeafe;
        }
        .parent-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.04em;
        }
        .parent-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 3.25rem;
            width: 100%;
            padding: 0.875rem 1.25rem;
            border-radius: 0.9rem;
            font-weight: 800;
            color: #ffffff;
            text-align: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .parent-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.18);
            filter: brightness(1.02);
        }
        .parent-action-btn--primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: 1px solid #1d4ed8;
        }
        .parent-action-btn--dark {
            background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
            border: 1px solid #0f172a;
        }
        .parent-action-btn--muted {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            box-shadow: none;
        }
    </style>

    <div class="py-12" x-data="parentTips()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Intro Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl relative overflow-hidden mb-12" style="background: linear-gradient(135deg, #4F46E5 0%, #2563EB 100%);">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-16 -mt-16 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-12 -mb-12 animate-pulse" style="animation-delay: 1.5s;"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="text-center md:text-left">
                        <h2 class="text-3xl md:text-5xl font-extrabold mb-4 tracking-tight drop-shadow-md text-white">Panduan Orang Tua Hebat</h2>
                        <p class="text-lg md:text-xl text-white/90 mb-8 max-w-2xl drop-shadow-sm font-medium">
                            Temukan tips praktis untuk mendampingi tumbuh kembang remaja di era digital. Baca artikelnya dan kumpulkan XP!
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="w-40 h-40 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm border-4 border-white/30 shadow-inner">
                            <span class="text-8xl filter drop-shadow-lg">👨‍👩‍👧‍👦</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center mt-8 mb-8">
                <div class="bg-white rounded-[2rem] shadow-lg border border-gray-100 p-2 inline-flex items-center justify-center gap-2">
                    <button type="button" @click="activeTab = 'articles'"
                        class="px-8 py-3 rounded-2xl font-bold transition-all min-w-40"
                        :class="activeTab === 'articles' ? 'bg-primary text-white shadow-lg' : 'text-gray-600 hover:bg-gray-50'">
                        Artikel
                    </button>
                    <button type="button" @click="activeTab = 'pdfs'"
                        class="px-8 py-3 rounded-2xl font-bold transition-all min-w-40"
                        :class="activeTab === 'pdfs' ? 'bg-primary text-white shadow-lg' : 'text-gray-600 hover:bg-gray-50'">
                        Dokumen PDF
                    </button>
                </div>
            </div>

            <div x-show="activeTab === 'articles'" x-transition>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <template x-for="article in articles" :key="article.id">
                        <div class="parent-card overflow-hidden flex flex-col h-full group">
                            <div class="h-48 bg-gray-50 flex items-center justify-center relative overflow-hidden group-hover:bg-blue-50 transition-colors">
                                <div class="absolute inset-0 bg-blue-500/5 group-hover:bg-blue-500/10 transition-colors"></div>
                                <span class="text-8xl transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300" x-text="article.icon"></span>
                                
                                <div x-show="article.read" class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1">
                                    <span>✓</span> Dibaca
                                </div>
                            </div>
                            
                            <div class="p-8 flex-1 flex flex-col">
                                <div class="flex items-center gap-2 mb-4 text-sm text-ui-muted font-bold uppercase tracking-wider">
                                    <span class="parent-badge bg-blue-50 text-blue-700 border border-blue-100" x-text="article.time"></span>
                                    <span>•</span>
                                    <span class="text-accent-yellow" x-text="'+ ' + article.xp + ' XP'"></span>
                                </div>
                                
                                <h3 class="text-2xl font-bold text-ui-dark mb-4 leading-tight group-hover:text-primary transition-colors" x-text="article.title"></h3>
                                <p class="text-gray-500 mb-8 flex-1 line-clamp-3" x-text="article.intro"></p>
                                
                                <button @click="openArticle(article)" class="parent-action-btn"
                                    :class="article.read ? 'parent-action-btn--muted' : 'parent-action-btn--primary'">
                                    <span x-text="article.read ? 'Baca Lagi' : 'Baca Sekarang'"></span>
                                    <span x-show="!article.read">→</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="activeTab === 'pdfs'" x-transition>
                @php
                    $parentPdfs = [
                        [
                            'key' => 'edukasi-aksi-remaja',
                            'title' => 'Edukasi & Aksi Remaja untuk gizi & Pencegahan Anemia',
                            'drive_id' => '1Nj0QRQd_0YErB-ywfKwgvmDIps1RWogY',
                            'view_url' => 'https://drive.google.com/file/d/1Nj0QRQd_0YErB-ywfKwgvmDIps1RWogY/view?usp=drive_link',
                        ],
                        [
                            'key' => 'kita-beraksi',
                            'title' => 'Kita Beraksi',
                            'drive_id' => '1OBLbf-OtzhKy0TsWdVUfPxoU1OiBCEcn',
                            'view_url' => 'https://drive.google.com/file/d/1OBLbf-OtzhKy0TsWdVUfPxoU1OiBCEcn/view?usp=drive_link',
                        ],
                        [
                            'key' => 'kita-berani',
                            'title' => 'Kita Berani',
                            'drive_id' => '1vkJMWRA23th9Zg1s4B4VQlWFjVN4N3aI',
                            'view_url' => 'https://drive.google.com/file/d/1vkJMWRA23th9Zg1s4B4VQlWFjVN4N3aI/view?usp=drive_link',
                        ],
                        [
                            'key' => 'kita-berkolaborasi',
                            'title' => 'Kita Berkolaborasi',
                            'drive_id' => '108N_FedNBSi7emoV-aeToAINIAwJNAJ2',
                            'view_url' => 'https://drive.google.com/file/d/108N_FedNBSi7emoV-aeToAINIAwJNAJ2/view?usp=drive_link',
                        ],
                    ];
                @endphp

                <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden">
                    <div class="p-8 border-b border-gray-100">
                        <h3 class="text-2xl md:text-3xl font-extrabold text-ui-dark">Dokumen PDF</h3>
                        <p class="mt-2 text-gray-600 text-base md:text-lg">Buka untuk melihat di tab baru, atau unduh untuk disimpan (via Google Drive).</p>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach ($parentPdfs as $pdf)
                            <div class="parent-card p-6 flex flex-col h-full min-h-[270px]">
                                <div class="flex items-start gap-4 flex-1">
                                    <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 shadow-sm flex items-center justify-center shrink-0">
                                        <span class="text-3xl leading-none">📄</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="parent-badge bg-blue-50 text-blue-700 border border-blue-100">Google Drive</div>
                                        <div class="text-xl font-extrabold text-ui-dark leading-snug min-h-[88px] mt-3">{{ $pdf['title'] }}</div>
                                        <div class="text-sm text-gray-500 mt-2 font-medium">Klik buka untuk membaca, atau download untuk menyimpan.</div>
                                    </div>
                                </div>
                                <div class="mt-6 flex gap-3 pt-3">
                                    <a href="{{ $pdf['view_url'] }}" target="_blank" rel="noopener"
                                        class="parent-action-btn parent-action-btn--primary flex-1">
                                        <span>↗</span>
                                        Buka
                                    </a>
                                    <a href="{{ 'https://drive.google.com/uc?export=download&id='.$pdf['drive_id'] }}" target="_blank" rel="noopener"
                                        class="parent-action-btn parent-action-btn--dark flex-1">
                                        <span>↓</span>
                                        Download
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
            <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100">
                    <h3 class="text-2xl md:text-3xl font-extrabold text-ui-dark">Quick Win Kemendukbangga (Kemendikbud & BKKBN)</h3>
                    <p class="mt-2 text-gray-600 text-base md:text-lg">Inisiatif strategis untuk mempercepat pembangunan keluarga berkualitas melalui program yang terukur, berdampak cepat, dan tepat sasaran.</p>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <div class="text-sm font-bold text-blue-700 bg-blue-50 inline-block px-3 py-1 rounded-lg mb-4">5 Program Unggulan</div>
                        <ol class="space-y-4 list-decimal pl-6">
                            <li>
                                <span class="font-bold">GENTING (Gerakan Orang Tua Asuh Cegah Stunting):</span>
                                <span> Percepatan pencegahan stunting dengan melibatkan peran masyarakat sebagai orang tua asuh bagi anak berisiko.</span>
                            </li>
                            <li>
                                <span class="font-bold">TAMASYA (Taman Asuh Sayang Anak):</span>
                                <span> Penyediaan layanan daycare dan pengasuhan berkualitas untuk memastikan anak usia dini tumbuh dengan kasih sayang.</span>
                            </li>
                            <li>
                                <span class="font-bold">GATI (Gerakan Ayah Teladan Indonesia):</span>
                                <span> Mendorong partisipasi aktif dan peran krusial ayah dalam pengasuhan serta dinamika keluarga.</span>
                            </li>
                            <li>
                                <span class="font-bold">SIDAYA (Lansia Berdaya):</span>
                                <span> Pemberdayaan lansia melalui sekolah lansia, pelatihan kewirausahaan, dan penyediaan fasilitas khusus.</span>
                            </li>
                            <li>
                                <span class="font-bold">Super Apps Keluarga:</span>
                                <span> Platform digital berbasis AI yang menyatukan data PUSDATIN, layanan konseling, edukasi parenting, info KB, dan penanganan stunting dalam satu akses.</span>
                            </li>
                        </ol>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-emerald-700 bg-emerald-50 inline-block px-3 py-1 rounded-lg mb-4">Tujuan & Manfaat Utama</div>
                        <ul class="space-y-3 list-disc pl-6 text-gray-700">
                            <li><span class="font-bold">Percepatan Kualitas:</span> Mewujudkan keluarga berencana yang sehat, tidak miskin, dan bebas stunting secara efisien.</li>
                            <li><span class="font-bold">Dampak Nyata:</span> Memberikan solusi konkret bagi masyarakat dalam waktu singkat.</li>
                            <li><span class="font-bold">Sinergi Strategis:</span> Kolaborasi antara pemerintah, sektor swasta, dan masyarakat demi Indonesia Maju.</li>
                            <li><span class="font-bold">Proteksi & Pemberdayaan:</span> Fokus pada pencegahan stunting sekaligus meningkatkan kualitas hidup pemuda hingga lansia.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article Modal -->
        <template x-teleport="body">
            <div x-show="showModal" class="relative z-[9999]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity"></div>

                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                        <div x-show="showModal" 
                             x-transition:enter="ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave="ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border-4 border-white/20">
                            
                            <template x-if="selectedArticle">
                                <div>
                                    <!-- Modal Header -->
                                    <div class="bg-primary px-4 py-6 sm:px-8 relative overflow-hidden">
                                        <div class="absolute top-0 right-0 opacity-10 transform translate-x-1/4 -translate-y-1/4">
                                            <span class="text-9xl" x-text="selectedArticle.icon"></span>
                                        </div>
                                        
                                        <div class="relative z-10">
                                            <div class="flex items-center gap-3 mb-4">
                                                <span class="bg-white/20 backdrop-blur-md text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider" x-text="selectedArticle.time"></span>
                                                <span class="bg-accent-yellow text-ui-dark px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                                                    <span>⭐</span> <span x-text="selectedArticle.xp + ' XP'"></span>
                                                </span>
                                            </div>
                                            <h3 class="text-3xl font-black text-white leading-tight" x-text="selectedArticle.title"></h3>
                                        </div>
                                        
                                        <button @click="showModal = false" class="absolute top-4 right-4 text-white/70 hover:text-white bg-black/20 hover:bg-black/40 rounded-full p-2 transition-all">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Modal Body -->
                                    <div class="px-4 py-8 sm:px-8 max-h-[60vh] overflow-y-auto custom-scrollbar bg-gray-50" id="article-content">
                                        <p class="text-lg text-gray-700 font-medium leading-relaxed mb-8 italic border-l-4 border-accent-yellow pl-4" x-text="selectedArticle.intro"></p>
                                        
                                        <template x-for="section in selectedArticle.content" :key="section.title">
                                            <div class="mb-8">
                                                <h4 class="text-xl font-bold text-primary mb-4 flex items-center gap-2">
                                                    <span class="w-2 h-8 bg-primary rounded-full"></span>
                                                    <span x-text="section.title"></span>
                                                </h4>
                                                
                                                <div class="space-y-4">
                                                    <template x-for="item in section.items" :key="item.title">
                                                        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:border-blue-200 transition-colors">
                                                            <h5 class="font-bold text-ui-dark mb-1 text-lg" x-text="item.title"></h5>
                                                            <p class="text-gray-600 leading-relaxed" x-text="item.desc"></p>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                        
                                        <div class="h-8"></div> <!-- Spacer -->
                                    </div>

                                    <!-- Modal Footer -->
                                    <div class="bg-white px-4 py-6 sm:px-8 border-t border-gray-100 flex justify-between items-center">
                                        <p class="text-sm text-gray-500 hidden sm:block">Scroll sampai bawah untuk menyelesaikan.</p>
                                        <button @click="finishReading" 
                                                class="w-full sm:w-auto px-8 py-4 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark hover:scale-105 transition-all flex items-center justify-center gap-2 group">
                                            <span x-text="selectedArticle.read ? 'Tutup' : 'Selesai Membaca & Ambil XP'"></span>
                                            <span class="group-hover:translate-x-1 transition-transform" x-show="!selectedArticle.read">🚀</span>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- XP Animation Overlay -->
        <div x-show="showXpAnimation" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-50"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-50"
             class="fixed inset-0 z-[10000] flex items-center justify-center pointer-events-none">
            <div class="relative">
                <div class="absolute inset-0 bg-yellow-400 blur-[100px] opacity-50 rounded-full animate-pulse"></div>
                <div class="relative bg-white p-8 rounded-[3rem] shadow-2xl text-center border-8 border-accent-yellow transform animate-bounce-in">
                    <div class="text-8xl mb-4 animate-bounce">⭐</div>
                    <h2 class="text-4xl font-black text-ui-dark mb-2">HEBAT!</h2>
                    <p class="text-xl text-gray-600 mb-4">Kamu mendapatkan</p>
                    <div class="text-6xl font-black text-primary mb-2" x-text="'+' + xpEarned"></div>
                    <div class="text-2xl font-bold text-accent-yellow">XP POINTS</div>
                </div>
            </div>
            
            <!-- Confetti (CSS only simple version) -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <template x-for="i in 20">
                    <div class="absolute w-4 h-4 rounded-full animate-confetti"
                         :style="`
                            left: ${Math.random() * 100}%;
                            top: -10%;
                            background-color: ${['#FFD700', '#FF6B6B', '#4CAF50', '#2196F3'][Math.floor(Math.random() * 4)]};
                            animation-duration: ${Math.random() * 2 + 1}s;
                            animation-delay: ${Math.random() * 0.5}s;
                         `">
                    </div>
                </template>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
        .animate-confetti {
            animation-name: confetti;
            animation-timing-function: ease-in;
            animation-fill-mode: forwards;
        }
    </style>
</x-app-layout>
