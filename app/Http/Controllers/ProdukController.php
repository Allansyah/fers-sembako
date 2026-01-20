<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    // public function index()
    // {
    //     return view('produk.index', [
    //         'produks' => Produk::with('kategori')->latest()->get(),
    //         'kategoris' => Kategori::all()
    //     ]);
    // }

    public function index()
    {
        return view('produk.index', [
            'title' => 'Produk',
            'produks' => Produk::with('kategori')->latest()->get(),
            'kategoris' => Kategori::all()
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_produk' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'required'
        ]);

        Produk::create([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan');
    }
    // public function edit(Produk $produk)
    // {
    //     return view('produk.edit', [
    //         'produk' => $produk,
    //         'kategoris' => Kategori::all(),
    //     ]);
    // }

    public function update(Request $request, Produk $produk)
    {
        $produk->update([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi
        ]);

        return back()->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus');
    }
}
