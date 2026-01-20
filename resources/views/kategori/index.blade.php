<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div x-data="{ openTambah: false, openEdit: false, editData: {} }">

        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold"></h1>
            {{-- <button @click="openTambah=true" class="bg-green-600 text-white px-4 py-2 rounded">
                + Tambah
            </button> --}}
            <button @click="openTambah=true" class="bg-green-600 text-white px-4 py-2 rounded mr-24">
                + Tambah
            </button>

        </div>

        @if (session('success'))
            <div class="mb-3 p-2 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full bg-white shadow rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoris as $k)
                    <tr class="border-t">
                        <td class="p-3">{{ $k->nama_kategori }}</td>
                        <td class="p-3 flex gap-2">
                            <button @click="openEdit=true; editData={{ $k }}"
                                class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('kategori.destroy', $k->id) }}">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus data?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <!-- MODAL TAMBAH -->
        <!-- MODAL TAMBAH -->
        <div x-show="openTambah" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div @click.away="openTambah = false" class="bg-white w-full max-w-md rounded-lg p-6 shadow-lg">
                <h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>

                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf

                    <div class="mb-3">
                        <input type="text" name="nama_kategori" placeholder="Nama"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <textarea name="deskripsi" placeholder="Deskripsi" class="w-full border rounded px-3 py-2" required></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="openTambah = false" class="px-4 py-2 border rounded">
                            Batal
                        </button>
                        <button class="px-4 py-2 bg-green-600 text-white rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>



        <!-- MODAL EDIT -->
        <div x-show="openEdit" class="fixed inset-0 bg-black/50 flex items-center justify-center">
            <div class="bg-white w-full max-w-md p-6 rounded">
                <h2 class="text-xl font-bold mb-4">Edit Kategori</h2>

                <form method="POST" :action="'/kategori/' + editData.id">
                    @csrf @method('PUT')

                    <input type="text" name="nama_kategori" x-model="editData.nama_kategori"
                        class="w-full border p-2 mb-3 rounded">

                    <textarea name="deskripsi" x-model="editData.deskripsi" class="w-full border p-2 mb-3 rounded"></textarea>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="openEdit=false">Batal</button>
                        <button class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layout>
