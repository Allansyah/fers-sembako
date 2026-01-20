<div x-show="openTambah" class="fixed inset-0 bg-black/50 flex items-center justify-center">
    <div @click.away="openTambah=false" class="bg-white p-6 rounded w-full max-w-lg">
        <h2 class="text-lg font-bold mb-4">Tambah Produk</h2>

        <form method="POST" action="{{ route('produk.store') }}">
            @csrf

            <select name="kategori_id" class="w-full border p-2 mb-3" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>

            <input name="nama_produk" placeholder="Nama Produk" class="w-full border p-2 mb-3">
            <input name="harga" type="number" placeholder="Harga" class="w-full border p-2 mb-3">
            <input name="stok" type="number" placeholder="Stok" class="w-full border p-2 mb-3">

            <textarea name="deskripsi" placeholder="Deskripsi" class="w-full border p-2 mb-3"></textarea>

            <div class="flex justify-end gap-2">
                <button type="button" @click="openTambah=false">Batal</button>
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
