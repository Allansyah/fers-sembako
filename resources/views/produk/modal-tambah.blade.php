<!-- File: resources/views/produk/modal-tambah.blade.php -->
<div x-show="openTambah" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-8 overflow-y-auto">

    <div @click.away="openTambah = false" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
        class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden my-8">

        <!-- Modal Header - Fixed -->
        <div class="bg-gradient-to-r from-orange-500 to-pink-500 p-6 relative overflow-hidden sticky top-0 z-10">
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-20 -mt-20"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <span class="text-3xl">➕</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-white">Tambah Produk Baru</h2>
                        <p class="text-white/80 text-sm">Lengkapi informasi produk</p>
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

        <!-- Modal Body - Scrollable -->
        <div class="max-h-[60vh] overflow-y-auto">
            <form method="POST" action="{{ route('produk.store') }}" class="p-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kategori -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-purple-500">🏷️</span>
                            Kategori Produk
                        </label>
                        <select name="kategori_id" required
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 font-medium">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nama Produk -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-orange-500">📦</span>
                            Nama Produk
                        </label>
                        <input type="text" name="nama_produk" placeholder="Contoh: Beras Premium" required
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 font-medium">
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-green-500">💰</span>
                            Harga
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">Rp</span>
                            </div>
                            <input type="number" name="harga" placeholder="50000" required
                                class="w-full pl-16 pr-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 font-medium">
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-blue-500">📊</span>
                            Stok
                        </label>
                        <input type="number" name="stok" placeholder="100" required
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 font-medium">
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span class="text-pink-500">📝</span>
                            Deskripsi Produk
                        </label>
                        <textarea name="deskripsi" rows="4" placeholder="Jelaskan produk dengan detail..." required
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-orange-400 transition-all duration-200 resize-none font-medium"></textarea>
                    </div>
                </div>

                <!-- Action Buttons - Fixed at Bottom -->
                <div class="flex gap-3 mt-8 pt-6 border-t-2 border-gray-200 sticky bottom-0 bg-white">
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
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
