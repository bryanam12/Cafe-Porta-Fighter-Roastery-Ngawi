<?php

namespace App\Http\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProdukModel::with('kategoriRelasi'); // Eager loading

        if ($request->filled('namaProduk')) {
            $query->where('namaProduk', 'like', '%' . $request->namaProduk . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produkList = $query->paginate(10);
        $kategoriList = KategoriModel::orderBy('kategoriProduk', 'asc')->get(); // Ambil semua data kategori

        return view('produk.index', compact('produkList', 'kategoriList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoriList = KategoriModel::orderBy('kategoriProduk', 'asc')->get();
        return view('produk.create', compact('kategoriList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaProduk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0'
        ]);

        try {
            // Biarkan trigger database yang mengisi kodeProduk
            $produk = ProdukModel::create([
                'namaProduk' => $validated['namaProduk'],
                'kategori' => $validated['kategori'],
                'harga' => $validated['harga']
            ]);

            return redirect()->route('produk.index')
                            ->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()
                         ->with('error', 'Gagal menambahkan produk: '.$e->getMessage());
        }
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
    public function edit($id)
    {
        $produk = ProdukModel::findOrFail($id);
        $kategoriList = KategoriModel::all(); // Ambil semua kategori dari tabel kategori
        return view('produk.update', compact('produk', 'kategoriList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'namaProduk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0'
        ]);

        try {
            $produk = ProdukModel::findOrFail($id);
            $produk->update([
                'namaProduk' => $validated['namaProduk'],
                'kategori' => $validated['kategori'],
                'harga' => $validated['harga']
            ]);

            return redirect()->route('produk.index')
                            ->with('success', 'Produk berhasil diupdate!');
        } catch (\Exception $e) {
            return back()->withInput()
                         ->with('error', 'Gagal mengupdate produk: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $produk = ProdukModel::findOrFail($id);

            // Tambahkan pengecekan relasi jika produk terkait dengan transaksi/lainnya
            // Contoh:
            // if ($produk->transaksi()->count() > 0) {
            //     return redirect()->route('produk.index')
            //                     ->with('error', 'Produk tidak dapat dihapus karena sudah terkait dengan transaksi!');
            // }

            $produk->delete();

            return redirect()->route('produk.index')
                            ->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('produk.index')
                            ->with('error', 'Gagal menghapus produk: '.$e->getMessage());
        }
    }
}
