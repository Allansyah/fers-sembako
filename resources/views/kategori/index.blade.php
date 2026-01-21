<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div x-data="{ openTambah: false, openEdit: false, editData: {}, viewMode: 'grid' }">

        <!-- Header Section with Stats -->
        <div class="mb-8">
            <div class="grid lg:grid-cols-3 gap-6 mb-6">
                <!-- Main Title Card -->
                <div
                    class="lg:col-span-2 bg-gradient-to-br from-orange-500 via-red-500 to-pink-500 rounded-3xl p-8 text-white shadow-2xl">
                    <div class="flex items-start justify-between">
                        <div>
                            <div
                                class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-bold mb-4">
                                📂 Manajemen Kategori
                            </div>
                            <h1 class="text-4xl font-black mb-3">Kategori Produk</h1>
                            <p class="text-white/90 text-lg">Kelola dan organisir produk sembako dengan mudah</p>
                        </div>
                        <div class="hidden sm:block">
                            <div
                                class="w-20 h-20 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center">
                                <span class="text-5xl">🏷️</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="bg-white rounded-3xl p-6 shadow-xl border-2 border-gray-100">
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-orange-400 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <span class="text-3xl">📊</span>
                        </div>
                        <div class="text-4xl font-black text-gray-800 mb-1">{{ $kategoris->count() }}</div>
                        <div class="text-sm font-semibold text-gray-600">Total Kategori</div>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div
                class="flex flex-col sm:flex-row gap-4 items-center justify-between bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                <div class="flex gap-2">
                    <button @click="viewMode = 'grid'"
                        :class="viewMode === 'grid' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600'"
                        class="px-4 py-2 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Grid
                    </button>
                    <button @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600'"
                        class="px-4 py-2 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        List
                    </button>
                </div>

                <button @click="openTambah=true"
                    class="bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center gap-2 font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Kategori
                </button>
            </div>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-2xl p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="text-green-800 font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Grid View -->
        <div x-show="viewMode === 'grid'" x-transition>
            @if ($kategoris->count() > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($kategoris as $k)
                        <div
                            class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl border-2 border-gray-100 hover:border-orange-200 transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                            <!-- Card Header with Gradient -->
                            <div class="bg-gradient-to-br from-orange-400 to-pink-500 p-6 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16">
                                </div>
                                <div class="relative z-10">
                                    <div
                                        class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-xl mb-4">
                                        <span
                                            class="text-3xl font-black text-orange-500">{{ strtoupper(substr($k->nama_kategori, 0, 1)) }}</span>
                                    </div>
                                    <h3 class="text-2xl font-black text-white mb-2">{{ $k->nama_kategori }}</h3>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6">
                                <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">
                                    {{ $k->deskripsi }}
                                </p>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <button @click="openEdit=true; editData={{ $k }}"
                                        class="flex-1 px-4 py-3 bg-yellow-400 hover:bg-yellow-500 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('kategori.destroy', $k->id) }}"
                                        class="flex-1">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                            class="w-full px-4 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2.5"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl p-16 text-center shadow-xl border-2 border-dashed border-gray-300">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-6xl">📦</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum Ada Kategori</h3>
                    <p class="text-gray-600 mb-6">Mulai dengan menambahkan kategori produk pertama Anda</p>
                    <button @click="openTambah=true"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kategori Pertama
                    </button>
                </div>
            @endif
        </div>

        <!-- List View -->
        <div x-show="viewMode === 'list'" x-transition>
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-orange-500 to-pink-500 text-white">
                                <th class="p-5 text-left">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-black uppercase tracking-wider">Kategori</span>
                                    </div>
                                </th>
                                <th class="p-5 text-left">
                                    <span class="text-sm font-black uppercase tracking-wider">Deskripsi</span>
                                </th>
                                <th class="p-5 text-center">
                                    <span class="text-sm font-black uppercase tracking-wider">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($kategoris as $k)
                                <tr class="hover:bg-orange-50 transition-colors duration-200 group">
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center text-white font-black text-xl shadow-lg group-hover:scale-110 transition-transform">
                                                {{ strtoupper(substr($k->nama_kategori, 0, 1)) }}
                                            </div>
                                            <span
                                                class="font-bold text-gray-800 text-lg">{{ $k->nama_kategori }}</span>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <p class="text-gray-600 line-clamp-2">{{ $k->deskripsi }}</p>
                                    </td>
                                    <td class="p-5">
                                        <div class="flex gap-2 justify-center">
                                            <button @click="openEdit=true; editData={{ $k }}"
                                                class="px-5 py-2.5 bg-yellow-400 hover:bg-yellow-500 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('kategori.destroy', $k->id) }}">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                    class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2.5"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-16 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <span class="text-6xl">📦</span>
                                            <p class="text-xl font-bold text-gray-800">Belum ada kategori</p>
                                            <p class="text-gray-600">Klik tombol "Tambah Kategori" untuk memulai</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH -->
        <div x-show="openTambah" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4">
            <div @click.away="openTambah = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">

                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-orange-500 to-pink-500 p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-20 -mt-20"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                <span class="text-3xl">➕</span>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-white">Tambah Kategori</h2>
                                <p class="text-white/80 text-sm">Buat kategori produk baru</p>
                            </div>
                        </div>
                        <button @click="openTambah = false" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <form method="POST" action="{{ route('kategori.store') }}" class="p-8">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-orange-500">🏷️</span>
                            Nama Kategori
                        </label>
                        <input type="text" name="nama_kategori" placeholder="Contoh: Beras Premium"
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 font-medium"
                            required>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-orange-500">📝</span>
                            Deskripsi
                        </label>
                        <textarea name="deskripsi" rows="4" placeholder="Jelaskan kategori ini dengan detail..."
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 resize-none font-medium"
                            required></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="openTambah = false"
                            class="flex-1 px-6 py-4 border-2 border-gray-300 text-gray-700 rounded-2xl hover:bg-gray-50 font-bold transition-all duration-200">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 px-6 py-4 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT -->
        <div x-show="openEdit" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4">
            <div @click.away="openEdit = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">

                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-yellow-400 to-orange-500 p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-20 -mt-20"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                <span class="text-3xl">✏️</span>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-white">Edit Kategori</h2>
                                <p class="text-white/80 text-sm">Perbarui informasi kategori</p>
                            </div>
                        </div>
                        <button @click="openEdit = false" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <form method="POST" :action="'/kategori/' + editData.id" class="p-8">
                    @csrf @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-yellow-500">🏷️</span>
                            Nama Kategori
                        </label>
                        <input type="text" name="nama_kategori" x-model="editData.nama_kategori"
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-yellow-100 focus:border-yellow-400 transition-all duration-200 font-medium">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-yellow-500">📝</span>
                            Deskripsi
                        </label>
                        <textarea name="deskripsi" x-model="editData.deskripsi" rows="4"
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-yellow-100 focus:border-yellow-400 transition-all duration-200 resize-none font-medium"></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="openEdit = false"
                            class="flex-1 px-6 py-4 border-2 border-gray-300 text-gray-700 rounded-2xl hover:bg-gray-50 font-bold transition-all duration-200">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 px-6 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layout>
