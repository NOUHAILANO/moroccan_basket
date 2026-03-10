<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-2 group">
                        <div class="p-2.5 rounded-sm bg-emerald-50/50 group-hover:bg-emerald-100 transition duration-300">
                            <svg class="h-6 w-6 text-emerald-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-5M11 4v5a2 2 0 01-2 2H6m5-7a2 2 0 110 4 2 2 0 010-4z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11l-2.5 2.5m1 2.5a3.375 3.375 0 11-4.772-4.772a3.375 3.375 0 014.772 4.772z"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-serif text-lg tracking-[0.3em] uppercase text-emerald-950 hidden md:block">Boutique</span>
                            <span class="text-[9px] uppercase tracking-[0.4em] text-emerald-600 hidden md:block -mt-1 pl-1">Nouhaila</span>
                        </div>
                    </a>
                </div>
                <div class="hidden space-x-10 sm:-my-px sm:ms-12 sm:flex h-full">
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')" 
                        class="text-[11px] uppercase tracking-[0.2em] font-medium border-b-2 transition-all duration-300">
                        {{ __('Catalogue') }}
                    </x-nav-link>

                    <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')" 
                        class="relative text-[11px] uppercase tracking-[0.2em] font-medium border-b-2 transition-all duration-300 flex items-center gap-2">
                        {{ __('Panier') }}
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-900 text-[9px] font-bold text-white relative">
                                {{ count(session('cart')) }}
                                <span class="absolute -inset-0.5 animate-ping bg-emerald-800 rounded-full opacity-30"></span>
                            </span>
                        @endif
                    </x-nav-link>

                    @auth
                        @if(Auth::user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
                                class="text-[11px] uppercase tracking-[0.2em] font-bold text-emerald-700">
                                {{ __('Dashboard Admin') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-gray-100 text-[11px] uppercase tracking-widest font-medium rounded-sm text-gray-600 bg-gray-50/50 hover:bg-emerald-50 hover:text-emerald-900 transition duration-300">
                                <div>{{ Auth::user()->name }}</div>
                                <svg class="ms-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="text-[11px] uppercase tracking-widest">{{ __('Profil') }}</x-dropdown-link>
                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-[11px] uppercase tracking-widest text-red-600 hover:bg-red-50">
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-6">
                        <a href="{{ route('login') }}" class="text-[10px] uppercase tracking-[0.2em] text-gray-500 hover:text-emerald-900 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-emerald-900 text-white px-6 py-2.5 text-[10px] uppercase tracking-[0.2em] hover:bg-emerald-800 transition shadow-sm font-bold">S'inscrire</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>