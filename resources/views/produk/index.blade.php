<x-layout>
    <div x-data="{ openTambah: false }" class="p-6">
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
                            <form method="POST" action="{{ route('produk.destroy', $produk) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @include('produk.modal-tambah')
    </div>
</x-layout>
