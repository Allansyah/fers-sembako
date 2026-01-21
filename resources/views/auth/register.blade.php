<x-layout>
    <x-slot:title>Daftar</x-slot:title>

    <!-- Remove default padding from main content since we handle it ourselves -->
    <div class="-mx-4 -my-6 sm:-mx-6 lg:-mx-8">
        <div
            class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-green-50 via-white to-green-50">
            <div class="max-w-5xl w-full">

                <!-- Main Container -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                    <div class="grid md:grid-cols-2">

                        <!-- Left Side - Green Background with Illustration -->
                        <div
                            class="hidden md:block bg-gradient-to-br from-green-600 to-green-700 p-12 relative overflow-hidden">
                            <!-- Decorative circles -->
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>

                            <div class="relative z-10 h-full flex flex-col justify-center">
                                <!-- Logo/Icon -->
                                <div class="mb-8">
                                    <div
                                        class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h1 class="text-4xl font-bold text-white mb-4 leading-tight">
                                    Bergabung dengan SiTani! 🌾
                                </h1>
                                <p class="text-lg text-white/90 leading-relaxed mb-8">
                                    Mulai kelola bisnis pertanian Anda dengan lebih efisien dan profesional
                                </p>

                                <!-- Features -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-3 text-white/90">
                                        <div
                                            class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <span>Gratis selamanya</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/90">
                                        <div
                                            class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <span>Mudah digunakan</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/90">
                                        <div
                                            class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <span>Support 24/7</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - Register Form -->
                        <div class="p-8 md:p-12">
                            <!-- Header -->
                            <div class="mb-8">
                                <!-- Mobile Logo -->
                                <div class="md:hidden mb-6 flex justify-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-br from-green-600 to-green-700 rounded-2xl flex items-center justify-center">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                        </svg>
                                    </div>
                                </div>

                                <h2 class="text-3xl font-bold text-gray-800 mb-2">
                                    Buat Akun Baru
                                </h2>
                                <p class="text-gray-600">
                                    Isi formulir di bawah untuk mendaftar
                                </p>
                            </div>

                            <!-- Register Form -->
                            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                                @csrf

                                <!-- Name Field -->
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Lengkap
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                                            placeholder="John Doe"
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent focus:bg-white transition-all duration-200 @error('name') border-red-500 bg-red-50 @enderror"
                                            required autofocus>
                                    </div>
                                    @error('name')
                                        <div class="mt-2 flex items-center gap-2 text-red-600">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <p class="text-sm font-medium">{{ $message }}</p>
                                        </div>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                            </svg>
                                        </div>
                                        <input type="email" id="email" name="email"
                                            value="{{ old('email') }}" placeholder="nama@email.com"
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent focus:bg-white transition-all duration-200 @error('email') border-red-500 bg-red-50 @enderror"
                                            required>
                                    </div>
                                    @error('email')
                                        <div class="mt-2 flex items-center gap-2 text-red-600">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <p class="text-sm font-medium">{{ $message }}</p>
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password Field -->
                                <div>
                                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Password
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                        </div>
                                        <input type="password" id="password" name="password" placeholder="••••••••"
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent focus:bg-white transition-all duration-200 @error('password') border-red-500 bg-red-50 @enderror"
                                            required>
                                    </div>
                                    @error('password')
                                        <div class="mt-2 flex items-center gap-2 text-red-600">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <p class="text-sm font-medium">{{ $message }}</p>
                                        </div>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
                                </div>

                                <!-- Password Confirmation Field -->
                                <div>
                                    <label for="password_confirmation"
                                        class="block text-sm font-semibold text-gray-700 mb-2">
                                        Konfirmasi Password
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <input type="password" id="password_confirmation"
                                            name="password_confirmation" placeholder="••••••••"
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent focus:bg-white transition-all duration-200"
                                            required>
                                    </div>
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" id="terms" name="terms"
                                            class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500 focus:ring-2 cursor-pointer"
                                            required>
                                    </div>
                                    <label for="terms"
                                        class="ml-3 text-sm text-gray-700 cursor-pointer select-none">
                                        Saya menyetujui
                                        <a href="#"
                                            class="text-green-600 hover:text-green-700 font-medium">Syarat &
                                            Ketentuan</a>
                                        serta
                                        <a href="#"
                                            class="text-green-600 hover:text-green-700 font-medium">Kebijakan
                                            Privasi</a>
                                    </label>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3.5 px-6 rounded-xl transition-all duration-200 shadow-lg shadow-green-600/30 hover:shadow-xl hover:shadow-green-600/40 transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <span>Daftar Sekarang</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                            </form>

                            <!-- Divider -->
                            <div class="mt-6 mb-6">
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-300"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-4 bg-white text-gray-500">Atau</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center">
                                <p class="text-gray-600">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}"
                                        class="font-semibold text-green-600 hover:text-green-700 transition-colors">
                                        Masuk di sini
                                    </a>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer Info -->
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600">
                        © 2025 SiTani. Solusi manajemen pertanian modern.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-layout>
