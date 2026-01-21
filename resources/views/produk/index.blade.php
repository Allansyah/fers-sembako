<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div x-data="{ openTambah: false, openEdit: null, viewMode: 'grid' }">

        <!-- Hero Header with Gradient -->
        <div class="mb-8">
            <div class="grid lg:grid-cols-5 gap-6">
                <!-- Main Header Card -->
                <div
                    class="lg:col-span-3 bg-gradient-to-br from-orange-500 via-red-500 to-pink-500 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24 blur-2xl">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-bold mb-4">
                            📦 Manajemen Produk
                        </div>
                        <h1 class="text-5xl font-black mb-3">Produk Sembakoo</h1>
                        <p class="text-white/90 text-lg mb-6">Kelola stok dan informasi produk dengan mudah</p>

                        <button @click="openTambah=true"
                            class="bg-white text-orange-600 px-8 py-4 rounded-2xl font-bold shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-200 flex items-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Produk Baru
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="lg:col-span-2 grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl p-6 shadow-xl border-2 border-blue-100">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center mb-3 shadow-lg">
                            <span class="text-2xl">📦</span>
                        </div>
                        <div class="text-3xl font-black text-gray-800 mb-1">{{ $produks->count() }}</div>
                        <div class="text-sm font-semibold text-gray-600">Total Produk</div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-xl border-2 border-green-100">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-xl flex items-center justify-center mb-3 shadow-lg">
                            <span class="text-2xl">📊</span>
                        </div>
                        <div class="text-3xl font-black text-gray-800 mb-1">{{ $produks->sum('stok') }}</div>
                        <div class="text-sm font-semibold text-gray-600">Total Stok</div>
                    </div>

                    <div class="col-span-2 bg-white rounded-2xl p-6 shadow-xl border-2 border-purple-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <span class="text-2xl">🏷️</span>
                                </div>
                                <div>
                                    <div class="text-3xl font-black text-gray-800">{{ $kategoris->count() }}</div>
                                    <div class="text-sm font-semibold text-gray-600">Kategori Aktif</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- View Mode Toggle -->
        <div
            class="flex flex-col sm:flex-row gap-4 items-center justify-between bg-white rounded-2xl p-4 shadow-lg border-2 border-gray-100 mb-6">
            <div class="flex gap-2">
                <button @click="viewMode = 'grid'"
                    :class="viewMode === 'grid' ? 'bg-gradient-to-r from-orange-500 to-pink-500 text-white shadow-lg' :
                        'bg-gray-100 text-gray-600'"
                    class="px-6 py-3 rounded-xl font-bold transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Grid View
                </button>
                <button @click="viewMode = 'list'"
                    :class="viewMode === 'list' ? 'bg-gradient-to-r from-orange-500 to-pink-500 text-white shadow-lg' :
                        'bg-gray-100 text-gray-600'"
                    class="px-6 py-3 rounded-xl font-bold transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    List View
                </button>
            </div>

            <div class="text-sm text-gray-600 font-semibold">
                Menampilkan <span class="text-orange-600 font-black">{{ $produks->count() }}</span> produk
            </div>
        </div>

        <!-- Grid View -->
        <div x-show="viewMode === 'grid'" x-transition>
            @if ($produks->count() > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($produks as $produk)
                        <div
                            class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl border-2 border-gray-100 hover:border-orange-200 transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                            <!-- Product Image/Icon -->
                            <div class="bg-gradient-to-br from-orange-400 to-pink-500 p-8 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16">
                                </div>
                                <div class="relative z-10 flex justify-center">
                                    <div
                                        class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center shadow-2xl">
                                        <span
                                            class="text-5xl font-black text-orange-500">{{ strtoupper(substr($produk->nama_produk, 0, 1)) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-6">
                                <!-- Category Badge -->
                                <div class="mb-3">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700">
                                        🏷️ {{ $produk->kategori->nama_kategori }}
                                    </span>
                                </div>

                                <!-- Product Name -->
                                <h3 class="text-xl font-black text-gray-800 mb-2 line-clamp-1">
                                    {{ $produk->nama_produk }}</h3>
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $produk->deskripsi }}</p>

                                <!-- Price & Stock -->
                                <div class="flex items-center justify-between mb-5 pb-5 border-b-2 border-gray-100">
                                    <div>
                                        <div class="text-xs text-gray-500 font-semibold mb-1">Harga</div>
                                        <div class="text-2xl font-black text-orange-600">
                                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs text-gray-500 font-semibold mb-1">Stok</div>
                                        @if ($produk->stok > 10)
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                                ✅ {{ $produk->stok }}
                                            </div>
                                        @elseif($produk->stok > 0)
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                                ⚠️ {{ $produk->stok }}
                                            </div>
                                        @else
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                ❌ Habis
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <button @click="openEdit = {{ $produk->id }}"
                                        class="flex-1 px-4 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('produk.destroy', $produk) }}"
                                        class="flex-1">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus produk ini?')"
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
                <div class="bg-white rounded-3xl p-20 text-center shadow-xl border-2 border-dashed border-gray-300">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-7xl">📦</span>
                    </div>
                    <h3 class="text-3xl font-black text-gray-800 mb-3">Belum Ada Produk</h3>
                    <p class="text-gray-600 mb-8 text-lg">Mulai dengan menambahkan produk pertama Anda</p>
                    <button @click="openTambah=true"
                        class="inline-flex items-center gap-3 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white px-10 py-5 rounded-2xl font-black text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Produk Pertama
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
                                    <span class="text-sm font-black uppercase tracking-wider">Produk</span>
                                </th>
                                <th class="p-5 text-left">
                                    <span class="text-sm font-black uppercase tracking-wider">Kategori</span>
                                </th>
                                <th class="p-5 text-left">
                                    <span class="text-sm font-black uppercase tracking-wider">Harga</span>
                                </th>
                                <th class="p-5 text-left">
                                    <span class="text-sm font-black uppercase tracking-wider">Stok</span>
                                </th>
                                <th class="p-5 text-center">
                                    <span class="text-sm font-black uppercase tracking-wider">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($produks as $produk)
                                <tr class="hover:bg-orange-50 transition-colors duration-200 group">
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center text-white font-black text-2xl shadow-lg group-hover:scale-110 transition-transform">
                                                {{ strtoupper(substr($produk->nama_produk, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-black text-gray-800 text-lg">
                                                    {{ $produk->nama_produk }}</div>
                                                <div class="text-sm text-gray-600 line-clamp-1">
                                                    {{ $produk->deskripsi }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <span
                                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-purple-100 text-purple-700">
                                            🏷️ {{ $produk->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                    <td class="p-5">
                                        <div class="font-black text-orange-600 text-lg">
                                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        @if ($produk->stok > 10)
                                            <span
                                                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-green-100 text-green-700">
                                                ✅ {{ $produk->stok }} unit
                                            </span>
                                        @elseif($produk->stok > 0)
                                            <span
                                                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-yellow-100 text-yellow-700">
                                                ⚠️ {{ $produk->stok }} unit
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-red-100 text-red-700">
                                                ❌ Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-5">
                                        <div class="flex gap-2 justify-center">
                                            <button @click="openEdit = {{ $produk->id }}"
                                                class="px-5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('produk.destroy', $produk) }}">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('Yakin ingin menghapus produk ini?')"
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
                                    <td colspan="5" class="p-16 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <span class="text-7xl">📦</span>
                                            <p class="text-2xl font-black text-gray-800">Belum ada produk</p>
                                            <p class="text-gray-600">Klik tombol "Tambah Produk Baru" untuk memulai</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT -->
        <!-- MODAL EDIT -->
        @foreach ($produks as $produk)
            <div x-show="openEdit === {{ $produk->id }}" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-8 overflow-y-auto"
                style="display: none;">

                <div @click.away="openEdit = null" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                    class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden my-8">

                    <!-- Modal Header - Fixed -->
                    <div
                        class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 relative overflow-hidden sticky top-0 z-10">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-20 -mt-20"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                    <span class="text-3xl">✏️</span>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-black text-white">Edit Produk</h2>
                                    <p class="text-white/80 text-sm">Perbarui informasi produk</p>
                                </div>
                            </div>
                            <button @click="openEdit = null" class="text-white/80 hover:text-white transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body - Scrollable -->
                    <div class="max-h-[60vh] overflow-y-auto">
                        <form method="POST" action="{{ route('produk.update', $produk) }}" class="p-8">
                            @csrf @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Kategori -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <span class="text-purple-500">🏷️</span>
                                        Kategori Produk
                                    </label>
                                    <select name="kategori_id"
                                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all duration-200 font-medium">
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" @selected($kategori->id == $produk->kategori_id)>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Nama Produk -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <span class="text-orange-500">📦</span>
                                        Nama Produk
                                    </label>
                                    <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"
                                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all duration-200 font-medium">
                                </div>

                                <!-- Harga -->
                                <div>
                                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <span class="text-green-500">💰</span>
                                        Harga
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                            <span class="text-gray-500 font-bold">Rp</span>
                                        </div>
                                        <input type="number" name="harga" value="{{ $produk->harga }}"
                                            class="w-full pl-16 pr-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all duration-200 font-medium">
                                    </div>
                                </div>

                                <!-- Stok -->
                                <div>
                                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <span class="text-blue-500">📊</span>
                                        Stok
                                    </label>
                                    <input type="number" name="stok" value="{{ $produk->stok }}"
                                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all duration-200 font-medium">
                                </div>

                                <!-- Deskripsi -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <span class="text-pink-500">📝</span>
                                        Deskripsi Produk
                                    </label>
                                    <textarea name="deskripsi" rows="4"
                                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all duration-200 resize-none font-medium">{{ $produk->deskripsi }}</textarea>
                                </div>
                            </div>

                            <!-- Action Buttons - Fixed at Bottom -->
                            <div class="flex gap-3 mt-8 pt-6 border-t-2 border-gray-200 sticky bottom-0 bg-white">
                                <button type="button" @click="openEdit = null"
                                    class="flex-1 px-6 py-4 border-2 border-gray-300 text-gray-700 rounded-2xl hover:bg-gray-50 font-bold transition-all duration-200">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="flex-1 px-6 py-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Update Produk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- MODAL TAMBAH -->
        @include('produk.modal-tambah')
    </div>
</x-layout>
