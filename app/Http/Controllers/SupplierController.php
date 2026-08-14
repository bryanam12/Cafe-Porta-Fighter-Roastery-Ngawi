<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierModel;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // app/Http/Controllers/SupplierController.php

    public function index(Request $request)
    {
        $query = SupplierModel::query();

        // Filter nama supplier
        if ($request->filled('namaSupplier')) {
            $query->where('namaSupplier', 'like', '%'.$request->namaSupplier.'%');
        }

        // Filter barang
        if ($request->filled('barang')) {
            $query->where('barang', $request->barang);
        }

        $suppliers = $query->paginate(10);

        // Ambil data barang unik dari supplier
        $barangList = SupplierModel::select('barang')
                        ->whereNotNull('barang')
                        ->distinct()
                        ->orderBy('barang')
                        ->pluck('barang');

        return view('supplier.index', [
            'suppliers' => $suppliers,
            'barangList' => $barangList
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lastId = SupplierModel::orderBy('id', 'desc')->first()->id ?? 0;
        return view('supplier.create', compact('lastId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaSupplier' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'barang' => 'required|string|max:255',
        ]);

        // KodeSupplier akan otomatis dibuat oleh model
        $supplier = SupplierModel::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan');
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
    // app/Http/Controllers/SupplierController.php

    public function edit($id)
    {
        $supplier = SupplierModel::findOrFail($id);
        return view('supplier.update', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SupplierModel $supplier)
    {
        $validated = $request->validate([
            'namaSupplier' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'barang' => 'required|string|max:255',
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SupplierModel $supplier)
    {
        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil dihapus');
    }
}
