<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
     <div x-data="{ openTambah: false, openEdit: null }" class="p-6">

        <button @click="openTambah=true" class="mb-4 bg-green-600 text-white px-4 py-2 rounded">
            + Tambah Produk
        </button>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Kategori</th>
                    <th class="border p-2">Harga</th>
                    <th class="border p-2">Stok</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produk)
                    <tr>
                        <td class="border p-2">{{ $produk->nama_produk }}</td>
                        <td class="border p-2">{{ $produk->kategori->nama_kategori }}</td>
                        <td class="border p-2">Rp {{ number_format($produk->harga) }}</td>
                        <td class="border p-2">{{ $produk->stok }}</td>
                        <td class="border p-2 flex gap-2">
                            <button @click="openEdit = {{ $produk->id }}" class="text-blue-600">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('produk.destroy', $produk) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @foreach ($produks as $produk)
            <div x-show="openEdit === {{ $produk->id }}" x-cloak
                class="fixed inset-0 bg-black/50 flex items-center justify-center">
                <div class="bg-white w-1/2 rounded p-6">
                    <h2 class="text-lg font-bold mb-4">Edit Produk</h2>

                    <form method="POST" action="{{ route('produk.update', $produk) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="kategori_id" class="w-full border p-2">
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected($kategori->id == $produk->kategori_id)>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"
                                class="w-full border p-2">
                        </div>

                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="harga" value="{{ $produk->harga }}"
                                class="w-full border p-2">
                        </div>

                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" value="{{ $produk->stok }}" class="w-full border p-2">
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="w-full border p-2">{{ $produk->deskripsi }}</textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" @click="openEdit = null"
                                class="px-4 py-2 bg-gray-400 text-white rounded">
                                Batal
                            </button>

                            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        @include('produk.modal-tambah')
        </div>
</x-layout>
