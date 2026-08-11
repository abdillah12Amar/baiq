<section class="space-y-4 sm:space-y-6">
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-500 hover:bg-red-600 text-white px-5 sm:px-6 py-3 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all active:scale-95 w-full sm:w-auto justify-center text-sm sm:text-base min-h-[48px]"
    >{{ __('Hapus Akun Saya') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-4 sm:p-8 space-y-4 max-w-[calc(100vw-2rem)]">
            @csrf
            @method('delete')

            <h2 class="text-lg sm:text-xl font-bold text-gray-900 text-pretty">
                {{ __('Apakah kamu yakin ingin menghapus akun?') }}
            </h2>

            <p class="mt-2 text-xs sm:text-sm text-gray-600 text-pretty">
                {{ __('Setelah akun dihapus, semua data (XP, Level, Progress Game) akan hilang permanen. Masukkan password untuk konfirmasi.') }}
            </p>

            <div class="mt-4 sm:mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl sm:rounded-2xl border-gray-200 focus:border-red-500 focus:ring-red-500 text-sm sm:text-base py-3 sm:py-auto min-h-[48px]"
                    placeholder="{{ __('Masukkan Password Kamu') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1 sm:mt-2 text-xs sm:text-sm" />
            </div>

            <div class="mt-4 sm:mt-6 flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3">
                <x-secondary-button x-on:click="$dispatch('close')" class="rounded-xl w-full sm:w-auto justify-center min-h-[44px]">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="bg-red-600 hover:bg-red-700 rounded-xl w-full sm:w-auto justify-center min-h-[44px]">
                    {{ __('Ya, Hapus Akun') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
