<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" class="text-ui-dark font-bold uppercase text-xs tracking-wider" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>
 
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-ui-dark font-bold uppercase text-xs tracking-wider" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
        </div>
 
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2 p-4 bg-yellow-50 rounded-2xl border border-yellow-100">
                <p class="text-sm text-yellow-800">
                    {{ __('Email kamu belum diverifikasi.') }}
 
                    <button form="send-verification" class="underline text-sm text-yellow-600 hover:text-yellow-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                        {{ __('Klik di sini untuk kirim ulang email verifikasi.') }}
                    </button>
                </p>
 
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-bold text-sm text-green-600">
                        {{ __('Link verifikasi baru sudah dikirim ke email kamu.') }}
                    </p>
                @endif
            </div>
        @endif

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button class="bg-primary hover:bg-blue-600 text-white px-6 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all active:scale-95">{{ __('Simpan Perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold flex items-center gap-1"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ __('Tersimpan!') }}
                </p>
            @endif
        </div>
    </form>
</section>
