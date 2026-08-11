<nav x-data="{ open: false }" x-on:click.outside="open = false" class="bg-primary bg-gradient-to-r from-primary to-indigo-500 border-b border-primary-dark shadow-lg fixed top-0 left-0 right-0 z-50 w-full safe-area-top">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
        <div class="flex justify-between h-14 sm:h-16 items-center">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="touch-target flex items-center">
                        <x-application-logo class="block h-9 w-9 sm:h-12 sm:w-auto fill-current text-white" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-4 lg:space-x-8 sm:-my-px sm:ms-6 lg:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Beranda') }}
                    </x-nav-link>
                    <x-nav-link :href="route('games.index')" :active="request()->routeIs('games.index')">
                        {{ __('Topik Game') }}
                    </x-nav-link>
                    <x-nav-link :href="route('parents')" :active="request()->routeIs('parents')">
                        {{ __('Info Orang Tua') }}
                    </x-nav-link>
                    <x-nav-link :href="route('faq')" :active="request()->routeIs('faq')">
                        {{ __('Bantuan') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 sm:px-4 py-2 border border-white/20 text-sm sm:text-base leading-4 font-bold rounded-full text-primary bg-white/95 hover:bg-yellow-50 focus:outline-none transition ease-in-out duration-150 shadow-md touch-target min-h-[44px]">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full mr-1 sm:mr-2" alt="Avatar">
                            <div class="hidden md:block truncate max-w-[120px]">{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 sm:h-5 sm:w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-1 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-blue-100 hover:text-white hover:bg-primary-dark focus:outline-none transition duration-150 ease-in-out touch-target min-h-[48px] min-w-[48px]">
                    <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden shadow-2xl max-h-[85vh] overflow-y-auto">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <span class="mr-2">🏠</span> {{ __('Beranda') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('games.index')" :active="request()->routeIs('games.index')">
                <span class="mr-2">🎮</span> {{ __('Topik Game') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('parents')" :active="request()->routeIs('parents')">
                <span class="mr-2">👨‍👩‍👧‍👦</span> {{ __('Info Orang Tua') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('faq')" :active="request()->routeIs('faq')">
                <span class="mr-2">❓</span> {{ __('Bantuan') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-primary/30 px-3 bg-primary-dark/20">
            <div class="px-2 flex items-center mb-3">
                 <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" class="w-12 h-12 rounded-full mr-3 border-2 border-white shadow-md" alt="Avatar">
                <div class="min-w-0 flex-1">
                    <div class="font-bold text-base sm:text-lg text-white truncate">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs sm:text-sm text-blue-200 truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    <span class="mr-2">👤</span> {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <span class="mr-2">🚪</span> {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
