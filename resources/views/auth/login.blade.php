{{-- <!DOCTYPE html>
< lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk - HarvestHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head> --}}
<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="bg-gray-50 font-sans">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <div class="min-h-screen flex">

            <!-- Left Side - Green Background -->
            <div class="hidden lg:flex lg:w-1/2 bg-green-600 items-center justify-center p-12">
                <div class="text-white max-w-md">
                    <h1 class="text-5xl font-bold mb-6 leading-tight">
                        Selamat Datang Kembali!
                    </h1>
                    <p class="text-xl text-white/90 leading-relaxed">
                        Login untuk melanjutkan belanja produk segar dari petani lokal terpercaya
                    </p>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
                <div class="w-full max-w-md">

                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-4xl font-bold text-gray-800 mb-2">
                            Masuk
                        </h2>
                        <p class="text-gray-600">
                            Masukkan email dan password Anda
                        </p>
                    </div>

                    <!-- Form -->

                    <form action="{{ route('login') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Email Field -->
                        {{-- <div>
                        <label for="email" class="block text-gray-700 font-medium mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" placeholder="nama@email.com"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                            required autofocus>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-gray-700 font-medium mb-2">
                            Password
                        </label>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                            required>
                    </div> --}}

                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">
                                Email
                            </label>

                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                class="w-full px-4 py-3 bg-white border rounded-xl focus:outline-none focus:ring-2 transition
           text-gray-700">

                            @error('email')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- pw --}}
                        <div>
                            <label for="password" class="block text-gray-700 font-medium mb-2">
                                Password
                            </label>

                            <input type="password" id="password" name="password" placeholder="••••••••"
                                class="w-full px-4 py-3 bg-white border rounded-xl focus:outline-none focus:ring-2 transition
           text-gray-700 ">

                            @error('password')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>



                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember" name="remember"
                                    class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <label for="remember" class="ml-2 text-gray-700 cursor-pointer">
                                    Ingat saya
                                </label>
                            </div>

                            {{-- @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-green-700 hover:text-green-800 transition">
                                Lupa password?
                            </a>
                        @endif --}}
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3.5 px-6 rounded-full transition shadow-lg shadow-green-700/30">
                            Masuk
                        </button>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-6 text-center text-gray-600">
                        Belum punya akun?
                        <a href="#" class="text-green-700 font-semibold hover:text-green-800 transition">
                            Daftar sekarang
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</x-layout>




{{-- note --}}

{{-- validaation error ketika user input kan harusnya error nah itu udah cuman kan sendiri sendiri aslinya bisa jadi sat --}}
{{-- contoh --}}
{{--  @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror 
                        --}}
