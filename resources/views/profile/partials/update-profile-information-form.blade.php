<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4 sm:space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" class="text-ui-dark font-bold uppercase text-[10px] sm:text-xs tracking-wider" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary text-sm sm:text-base py-3 sm:py-auto" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-1 sm:mt-2 text-xs sm:text-sm" :messages="$errors->get('name')" />
            </div>
 
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-ui-dark font-bold uppercase text-[10px] sm:text-xs tracking-wider" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary text-sm sm:text-base py-3 sm:py-auto" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-1 sm:mt-2 text-xs sm:text-sm" :messages="$errors->get('email')" />
            </div>
        </div>
 
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-1 sm:mt-2 p-3 sm:p-4 bg-yellow-50 rounded-xl sm:rounded-2xl border border-yellow-100">
                <p class="text-xs sm:text-sm text-yellow-800 text-pretty">
                    {{ __('Email kamu belum diverifikasi.') }}
 
                    <button form="send-verification" class="underline text-xs sm:text-sm text-yellow-600 hover:text-yellow-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 break-words">
                        {{ __('Klik di sini untuk kirim ulang email verifikasi.') }}
                    </button>
                </p>
 
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-bold text-xs sm:text-sm text-green-600 text-pretty">
                        {{ __('Link verifikasi baru sudah dikirim ke email kamu.') }}
                    </p>
                @endif
            </div>
        @endif

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 pt-3 sm:pt-4">
            <x-primary-button class="bg-primary hover:bg-blue-600 text-white px-5 sm:px-6 py-3 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all active:scale-95 w-full sm:w-auto justify-center text-sm sm:text-base min-h-[48px]">{{ __('Simpan Perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs sm:text-sm text-green-600 font-bold flex items-center gap-1"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ __('Tersimpan!') }}
                </p>
            @endif
        </div>
    </form>
</section>
