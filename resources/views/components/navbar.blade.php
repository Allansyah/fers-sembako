<nav class="bg-gradient-to-r from-orange-500 via-red-500 to-pink-500 shadow-lg" x-data="{ mobileMenuOpen: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-md group-hover:shadow-xl transition-all duration-300 group-hover:scale-110">
                        <span class="text-2xl">🛒</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-3xl font-bold text-white tracking-tight">Sembakoo</span>
                        <span class="text-xs text-orange-100 font-medium">Sembako Online</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:block">
                <div class="flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-white text-orange-600 shadow-md' : 'text-white hover:bg-white/20' }} text-sm font-semibold transition-all duration-300">
                        🏠 Beranda
                    </a>
                    <a href="{{ route('kategori.index') }}"
                        class="px-5 py-2 rounded-lg {{ request()->routeIs('kategori.*') ? 'bg-white text-orange-600 shadow-md' : 'text-white hover:bg-white/20' }} text-sm font-semibold transition-all duration-300">
                        📂 Kategori
                    </a>
                    <a href="{{ route('produk.index') }}"
                        class="px-5 py-2 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-white text-orange-600 shadow-md' : 'text-white hover:bg-white/20' }} text-sm font-semibold transition-all duration-300">
                        📦 Produk
                    </a>
                </div>
            </div>

            <!-- Right Side Icons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition-all duration-300 backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <span class="text-white font-semibold text-sm">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-white transition-transform" :class="open ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-xl bg-white py-2 shadow-xl ring-1 ring-black ring-opacity-5">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile Anda
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Ganti Password
                            </a>
                            <div class="border-t border-gray-100 mt-2 pt-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center gap-3 w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="/"
                        class="px-6 py-2.5 bg-white text-orange-600 rounded-lg font-semibold hover:bg-orange-50 transition-all duration-300 shadow-md hover:shadow-lg">
                        Login
                    </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="flex md:hidden">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    class="inline-flex items-center justify-center rounded-lg p-2.5 text-white hover:bg-white/20 transition-all">
                    <span class="sr-only">Open main menu</span>
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1" class="md:hidden bg-white shadow-lg">
        <div class="space-y-1 px-4 pt-4 pb-3">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-orange-100 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} px-4 py-3 text-base font-semibold transition-all">
                <span class="text-xl">🏠</span> Beranda
            </a>
            <a href="{{ route('kategori.index') }}"
                class="flex items-center gap-3 rounded-lg {{ request()->routeIs('kategori.*') ? 'bg-orange-100 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} px-4 py-3 text-base font-semibold transition-all">
                <span class="text-xl">📂</span> Kategori
            </a>
            <a href="{{ route('produk.index') }}"
                class="flex items-center gap-3 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-orange-100 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} px-4 py-3 text-base font-semibold transition-all">
                <span class="text-xl">📦</span> Produk
            </a>
        </div>

        @auth
            <div class="border-t border-gray-200 pt-4 pb-3">
                <div class="px-4 mb-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-orange-400 to-pink-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="text-base font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </div>
                <div class="space-y-1 px-4">
                    <a href="#"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile Anda
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        Ganti Password
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 w-full text-left rounded-lg px-4 py-3 text-base font-medium text-red-600 hover:bg-red-50 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="border-t border-gray-200 pt-4 pb-3">
                <div class="space-y-2 px-4">
                    <a href="/"
                        class="block text-center rounded-lg px-4 py-3 text-base font-semibold text-white bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 transition-all shadow-md">
                        Login
                    </a>
                </div>
            </div>
        @endauth
    </div>
</nav>
