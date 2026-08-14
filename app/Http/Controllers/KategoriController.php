<?php

namespace App\Http\Controllers;

use App\Models\KategoriModel;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoriList = KategoriModel::orderBy('kategoriProduk', 'asc')->get();

        return view('produk.kategori.index', compact('kategoriList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produk.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */



    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategori,kategoriProduk'
        ]);

        KategoriModel::create([
            'kategoriProduk' => $request->nama_kategori
            // Tambahkan field lain jika diperlukan
        ]);

        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil ditambahkan!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategori = KategoriModel::findOrFail($id);
        return view('produk.kategori.update', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategori = KategoriModel::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategori,kategoriProduk,'.$id
        ]);

        $kategori->update([
            'kategoriProduk' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = KategoriModel::findOrFail($id);

        // Cek apakah kategori digunakan oleh produk sebelum menghapus
        if($kategori->produk()->count() > 0) {
            return redirect()->route('kategori.index')
                            ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk!');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil dihapus!');

    }
}
