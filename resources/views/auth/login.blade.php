<x-layout>
    <x-slot:title>Login - Sembakoo</x-slot:title>

    <!-- Remove default padding -->
    <div class="-mx-4 -my-6 sm:-mx-6 lg:-mx-8">
        <!-- Full Screen Layout with Split Design -->
        <div class="min-h-screen grid lg:grid-cols-5 bg-white">

            <!-- LEFT SECTION - 2/5 Width - Login Form -->
            <div class="lg:col-span-2 flex items-center justify-center p-8 lg:p-12 bg-white relative">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute inset-0"
                        style="background-image: radial-gradient(circle, #f97316 1px, transparent 1px); background-size: 20px 20px;">
                    </div>
                </div>

                <div class="w-full max-w-md relative z-10">
                    <!-- Logo & Brand -->
                    <div class="text-center mb-10">
                        <div
                            class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-orange-400 to-pink-500 rounded-3xl shadow-2xl mb-6 transform hover:rotate-6 transition-transform duration-300">
                            <span class="text-5xl">🛒</span>
                        </div>
                        <h1 class="text-4xl font-black text-gray-900 mb-2">
                            Sembakoo
                        </h1>
                        <p class="text-gray-600 font-medium">Belanja Sembako Makin Gampang!</p>
                    </div>

                    <!-- Welcome Message -->
                    <div
                        class="bg-gradient-to-r from-orange-50 to-pink-50 rounded-2xl p-6 mb-8 border border-orange-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">
                            Halo! Selamat Datang 👋
                        </h2>
                        <p class="text-sm text-gray-600">
                            Masuk untuk mulai berbelanja kebutuhan harianmu
                        </p>
                    </div>

                    <!-- Login Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label for="email"
                                class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                                <span class="text-orange-500">📧</span>
                                Email Address
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                class="w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 text-gray-800 font-medium @error('email') border-red-400 @enderror"
                                required autofocus>
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 font-medium flex items-center gap-2">
                                    <span>⚠️</span> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password"
                                class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                                <span class="text-orange-500">🔒</span>
                                Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password"
                                class="w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 text-gray-800 font-medium @error('password') border-red-400 @enderror"
                                required>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 font-medium flex items-center gap-2">
                                    <span>⚠️</span> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Remember & Forgot -->
                        <div class="flex items-center justify-between pt-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" id="remember" name="remember"
                                    class="w-5 h-5 text-orange-500 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-400 cursor-pointer">
                                <span
                                    class="text-sm font-semibold text-gray-700 group-hover:text-orange-600 transition-colors">
                                    Ingat Saya
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-bold text-orange-600 hover:text-orange-700 hover:underline transition-all">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-bold py-5 px-6 rounded-2xl transition-all duration-300 shadow-lg shadow-orange-300/50 hover:shadow-xl hover:shadow-orange-400/60 transform hover:scale-[1.02] active:scale-[0.98] text-lg flex items-center justify-center gap-3">
                            <span>Masuk ke Akun</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>

                        <!-- Register Link -->
                        <div class="text-center pt-4">
                            <p class="text-gray-600 font-medium">
                                Belum punya akun?
                                <a href="/register"
                                    class="font-bold text-orange-600 hover:text-orange-700 underline decoration-2 underline-offset-4 transition-all">
                                    Daftar Gratis
                                </a>
                            </p>
                        </div>
                    </form>

                    <!-- Footer Links -->
                    <div class="mt-10 pt-8 border-t border-gray-200">
                        <div class="flex justify-center gap-6 text-xs text-gray-500">
                            <a href="#" class="hover:text-orange-600 transition-colors font-medium">Bantuan</a>
                            <span>•</span>
                            <a href="#" class="hover:text-orange-600 transition-colors font-medium">Kebijakan</a>
                            <span>•</span>
                            <a href="#" class="hover:text-orange-600 transition-colors font-medium">Syarat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SECTION - 3/5 Width - Hero/Promo Section -->
            <div
                class="hidden lg:block lg:col-span-3 bg-gradient-to-br from-orange-400 via-red-400 to-pink-500 relative overflow-hidden">
                <!-- Animated Background Elements -->
                <div class="absolute inset-0">
                    <div class="absolute top-20 right-20 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse">
                    </div>
                    <div class="absolute bottom-20 left-20 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"
                        style="animation-delay: 1s;"></div>
                    <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-white/5 rounded-full blur-2xl animate-pulse"
                        style="animation-delay: 2s;"></div>
                </div>

                <!-- Content -->
                <div class="relative z-10 h-full flex flex-col justify-center p-16">
                    <!-- Main Hero Text -->
                    <div class="mb-12">
                        <div class="inline-block mb-6">
                            <span
                                class="bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-full text-sm font-bold">
                                ✨ Platform Belanja Terpercaya #1
                            </span>
                        </div>
                        <h2 class="text-6xl font-black text-white mb-6 leading-tight">
                            Belanja Sembako<br />
                            Tanpa Ribet!
                        </h2>
                        <p class="text-2xl text-white/90 font-medium leading-relaxed max-w-2xl">
                            Dapatkan kebutuhan sehari-hari dengan harga terbaik,
                            pengiriman cepat, dan kualitas terjamin! 🚀
                        </p>
                    </div>

                    <!-- Feature Cards -->
                    <div class="grid grid-cols-2 gap-6 max-w-3xl">
                        <!-- Card 1 -->
                        <div
                            class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all transform hover:-translate-y-2 duration-300">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-5 shadow-xl">
                                <span class="text-3xl">💰</span>
                            </div>
                            <h3 class="text-white font-bold text-xl mb-2">Harga Terjangkau</h3>
                            <p class="text-white/80 text-sm leading-relaxed">
                                Promo menarik setiap hari untuk semua produk
                            </p>
                        </div>

                        <!-- Card 2 -->
                        <div
                            class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all transform hover:-translate-y-2 duration-300">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-5 shadow-xl">
                                <span class="text-3xl">🚚</span>
                            </div>
                            <h3 class="text-white font-bold text-xl mb-2">Kirim Express</h3>
                            <p class="text-white/80 text-sm leading-relaxed">
                                Pengiriman kilat langsung ke rumahmu
                            </p>
                        </div>

                        <!-- Card 3 -->
                        <div
                            class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all transform hover:-translate-y-2 duration-300">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-5 shadow-xl">
                                <span class="text-3xl">✅</span>
                            </div>
                            <h3 class="text-white font-bold text-xl mb-2">Produk Fresh</h3>
                            <p class="text-white/80 text-sm leading-relaxed">
                                Jaminan produk berkualitas dan selalu segar
                            </p>
                        </div>

                        <!-- Card 4 -->
                        <div
                            class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/15 transition-all transform hover:-translate-y-2 duration-300">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-5 shadow-xl">
                                <span class="text-3xl">🎁</span>
                            </div>
                            <h3 class="text-white font-bold text-xl mb-2">Bonus Menarik</h3>
                            <p class="text-white/80 text-sm leading-relaxed">
                                Poin reward & cashback untuk setiap belanja
                            </p>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="mt-16 flex gap-12">
                        <div>
                            <div class="text-5xl font-black text-white mb-2">10K+</div>
                            <div class="text-white/80 font-semibold">Pelanggan Setia</div>
                        </div>
                        <div>
                            <div class="text-5xl font-black text-white mb-2">500+</div>
                            <div class="text-white/80 font-semibold">Produk Tersedia</div>
                        </div>
                        <div>
                            <div class="text-5xl font-black text-white mb-2">4.9⭐</div>
                            <div class="text-white/80 font-semibold">Rating Kepuasan</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Wave Decoration -->
                <div class="absolute bottom-0 left-0 right-0">
                    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
                        <path
                            d="M0 0L60 10C120 20 240 40 360 46.7C480 53 600 47 720 43.3C840 40 960 40 1080 46.7C1200 53 1320 67 1380 73.3L1440 80V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V0Z"
                            fill="white" fill-opacity="0.1" />
                    </svg>
                </div>
            </div>

        </div>
    </div>
</x-layout>
