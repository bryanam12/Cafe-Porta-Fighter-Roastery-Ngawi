<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokModel;
use App\Models\SupplierModel;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = StokModel::with('supplier');

        // Filtering
        if ($request->filled('namaBarang')) {
            $query->where('namaBarang', 'like', '%'.$request->namaBarang.'%');
        }
        if ($request->filled('supplier')) {
            $query->where('kodeSupplier', $request->supplier);
        }

        $stokList = $query->paginate(10);
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();

        return view('stok.index', compact('stokList', 'supplierList'));
    }

    public function create()
    {
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();
        $lastBarang = StokModel::orderBy('id', 'desc')->first();
        $lastId = $lastBarang ? intval(substr($lastBarang->kodeBarang, 2)) : 0;

        return view('stok.create', compact('supplierList','lastBarang','lastId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kodeBarang' => 'required|unique:stok,kodeBarang',
            'namaBarang' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'stok_minimum' => 'integer|min:0|nullable',
            'satuan' => 'required|string|max:20',
            'kodeSupplier' => 'nullable|exists:supplier,kodeSupplier'
        ]);

        StokModel::create($validated);

        return redirect()->route('stok.index')
                        ->with('success', 'Stok baru berhasil ditambahkan!');
    }

    public function edit(StokModel $stok)
    {
        $supplierList = SupplierModel::orderBy('namaSupplier')->get(); // Tambahkan ini
        return view('stok.update', compact('stok', 'supplierList'));
    }

    public function update(Request $request, StokModel $stok)
    {
        $validated = $request->validate([
            'kodeBarang' => "required|unique:stok,kodeBarang,{$stok->id}",
            'namaBarang' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'stok_minimum' => 'integer|min:0|nullable',
            'satuan' => 'required|string|max:20',
            'kodeSupplier' => 'nullable|exists:supplier,kodeSupplier'
        ]);

        $stok->update([
            'kodeBarang' => $validated['kodeBarang'],
            'namaBarang' => $validated['namaBarang'],
            'jumlah' => $validated['jumlah'],
            'stok_minimum' => $validated['stok_minimum'],
            'satuan' => $validated['satuan'],
            'kodeSupplier' => $validated['kodeSupplier']
        ]);

        return redirect()->route('stok.index')
                        ->with('success', 'Stok berhasil diperbarui!');
    }

    public function destroy(StokModel $stok)
    {
        $stok->delete();
        return redirect()->route('stok.index')->with('success', 'Stok berhasil dihapus!');
    }
}
