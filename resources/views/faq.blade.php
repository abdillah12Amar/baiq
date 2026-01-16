<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
            <a href="{{ route('dashboard') }}" class="mr-4 text-ui-muted hover:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            Bantuan & FAQ
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- FAQ Section -->
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white overflow-hidden shadow-md rounded-3xl p-6 border border-gray-100 hover:shadow-lg transition-shadow">
                    <h3 class="text-lg font-bold text-ui-dark mb-2">Bagaimana cara memulai permainan?</h3>
                    <p class="text-ui-muted">Pilih topik yang ingin dipelajari, lalu tekan tombol 'Mulai' untuk memulai kuis interaktif.</p>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white overflow-hidden shadow-md rounded-3xl p-6 border border-gray-100 hover:shadow-lg transition-shadow">
                    <h3 class="text-lg font-bold text-ui-dark mb-2">Apakah progres saya akan tersimpan?</h3>
                    <p class="text-ui-muted">Ya, semua progress dan pembelajaran anda akan tersimpan otomatis.</p>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white overflow-hidden shadow-md rounded-3xl p-6 border border-gray-100 hover:shadow-lg transition-shadow">
                    <h3 class="text-lg font-bold text-ui-dark mb-2">Bagaimana cara mendapatkan Badge?</h3>
                    <p class="text-ui-muted">Badge diberikan ketika anda menyelesaikan topik dengan skor minimal 80%.</p>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white overflow-hidden shadow-md rounded-3xl p-6 border border-gray-100 hover:shadow-lg transition-shadow">
                    <h3 class="text-lg font-bold text-ui-dark mb-2">Bisakah orangtua melihat progress anak?</h3>
                    <p class="text-ui-muted">Ya, orang tua dapat melihat progress melalui menu 'Info Orang Tua'.</p>
                </div>
            </div>

            <!-- Contact Support Section -->
            <div class="bg-primary rounded-[2rem] p-8 text-center shadow-xl relative overflow-hidden group">
                <!-- Decorative Circles -->
                <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full -ml-10 -mt-10 animate-pulse"></div>
                <div class="absolute bottom-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-10 -mb-10 animate-pulse" style="animation-delay: 1s;"></div>
                
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-sm shadow-inner group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-white mb-2">Masih Butuh Bantuan?</h3>
                    <p class="text-blue-100 mb-8 max-w-md mx-auto">Tim kami siap membantu anda menjawab pertanyaan seputar aplikasi Game Kit.</p>
                    
                    <a href="https://wa.me/6283116631933" target="_blank" class="inline-flex items-center justify-center px-8 py-4 bg-white text-primary font-bold text-lg rounded-2xl shadow-lg hover:shadow-xl hover:bg-gray-50 hover:scale-105 transition-all duration-300 w-full sm:w-auto">
                        <svg class="w-6 h-6 mr-2 text-green-500" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Hubungi Layanan Pelanggan
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>