<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 sm:px-6 py-2.5 sm:py-3 min-h-[48px] bg-primary border border-transparent rounded-2xl font-bold text-sm sm:text-base text-white uppercase tracking-wider hover:bg-primary-dark active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg hover:shadow-xl transform touch-target w-full sm:w-auto']) }}>
    {{ $slot }}
</button>
