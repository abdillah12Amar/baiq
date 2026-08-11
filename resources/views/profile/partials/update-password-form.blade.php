<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-4 sm:space-y-6">
        @csrf
        @method('put')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <x-input-label for="update_password_current_password" :value="__('Password Saat Ini')" class="text-ui-dark font-bold uppercase text-[10px] sm:text-xs tracking-wider" />
                <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary text-sm sm:text-base py-3 sm:py-auto" autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1 sm:mt-2 text-xs sm:text-sm" />
            </div>
 
            <div>
                <x-input-label for="update_password_password" :value="__('Password Baru')" class="text-ui-dark font-bold uppercase text-[10px] sm:text-xs tracking-wider" />
                <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary text-sm sm:text-base py-3 sm:py-auto" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1 sm:mt-2 text-xs sm:text-sm" />
            </div>
        </div>
 
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Password')" class="text-ui-dark font-bold uppercase text-[10px] sm:text-xs tracking-wider" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 bg-white focus:border-primary focus:ring-primary text-sm sm:text-base py-3 sm:py-auto" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1 sm:mt-2 text-xs sm:text-sm" />
        </div>

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 pt-3 sm:pt-4">
            <x-primary-button class="bg-primary hover:bg-blue-600 text-white px-5 sm:px-6 py-3 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all active:scale-95 w-full sm:w-auto justify-center text-sm sm:text-base min-h-[48px]">{{ __('Ganti Password') }}</x-primary-button>

            @if (session('status') === 'password-updated')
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
                    {{ __('Berhasil diganti.') }}
                </p>
            @endif
        </div>
    </form>
</section>
