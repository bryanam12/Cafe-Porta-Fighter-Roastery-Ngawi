<?php

namespace App\Http\Controllers;

use App\Models\PengeluaranModel;
use Illuminate\Support\Facades\DB;
use App\Models\StokModel;
use App\Models\SupplierModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PengeluaranModel::with(['barang', 'supplier']);

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Filter supplier
        if ($request->filled('supplier')) {
            $query->whereHas('supplier', function($q) use ($request) {
                $q->where('kodeSupplier', $request->supplier);
            });
        }

        $pengeluaran = $query->orderBy('tanggal', 'desc')->paginate(10);
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();

        return view('pengeluaran.index', [
            'pengeluaran' => $pengeluaran,
            'supplierList' => $supplierList,
            'bulanTerpilih' => $request->bulan,
            'tahunTerpilih' => $request->tahun,
            'supplierTerpilih' => $request->supplier
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Konversi format tanggal
        $tanggal = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tanggal)->format('Y-m-d');

        // Validasi input
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'namaBarang' => 'required|exists:stok,id',
            'supplier_id' => 'required|exists:supplier,id',
            'jumlahBeli' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        // Normalisasi harga (hilangkan titik sebagai separator ribuan)
        $harga = str_replace('.', '', $request->harga);

        // Dapatkan data supplier
        $supplier = SupplierModel::findOrFail($request->supplier_id);

        // Generate kode belanja
        $lastId = PengeluaranModel::max('id') ?? 0;
        $kodeBelanja = 'BL' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        // Simpan data pengeluaran
        PengeluaranModel::create([
            'kodeBelanja' => $kodeBelanja,
            'tanggal' => $tanggal,
            'namaBarang' => $request->namaBarang,
            'kodeSupplier' => $supplier->id, // Simpan kode supplier, bukan ID
            'jumlahBeli' => $request->jumlahBeli,
            'harga' => $harga,
            'totalHarga' => $request->jumlahBeli * $harga,
        ]);

        // Update stok barang
        $stok = StokModel::find($request->namaBarang);
        $stok->jumlah += $request->jumlahBeli;
        $stok->save();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(PengeluaranModel $pengeluaran)
    {
        // return view('pengeluaran.show', compact('pengeluaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PengeluaranModel $pengeluaran)
    {
        $stok = StokModel::all();
        $supplierList = SupplierModel::all();
        return view('pengeluaran.update', compact('pengeluaran', 'stok', 'supplierList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PengeluaranModel $pengeluaran)
    {
        $request->validate([
            'kodeBelanja' => 'required|unique:pengeluaran,kodeBelanja,'.$pengeluaran->id,
            'tanggal' => 'required|date',
            'namaBarang' => 'required|exists:stok,id',
            'supplier_id' => 'required|exists:supplier,id',
            'jumlahBeli' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        // Konversi format tanggal
        $tanggal = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tanggal)->format('Y-m-d');

        // Normalisasi harga (hilangkan titik sebagai separator ribuan)
        $harga = str_replace('.', '', $request->harga);

        // Dapatkan supplier untuk kodeSupplier
        $supplier = SupplierModel::findOrFail($request->supplier_id);

        $pengeluaran->update([
            'kodeBelanja' => $request->kodeBelanja,
            'tanggal' => $tanggal,
            'namaBarang' => $request->namaBarang,
            'kodeSupplier' => $supplier->id, // Simpan kode supplier, bukan ID
            'jumlahBeli' => $request->jumlahBeli,
            'harga' => $harga,
            'totalHarga' => $request->jumlahBeli * $harga,
        ]);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PengeluaranModel $pengeluaran)
    {
        $pengeluaran->delete();
        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus');
    }

    /**
 * Show the form for creating a new resource.
 */

    public function create()
    {
        // Get the last ID for auto-generating kodeBelanja
        $lastRecord = PengeluaranModel::orderBy('id', 'desc')->first();
        $lastId = $lastRecord ? $lastRecord->id : 0;

        // Get stok data ordered by namaBarang
        $stok = StokModel::orderBy('namaBarang')->get();

        // Get supplier data ordered by namaSupplier
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();

        return view('pengeluaran.create', [
            'lastId' => $lastId,
            'stok' => $stok,
            'supplierList' => $supplierList
        ]);
    }

    public function laporanPengeluaran(Request $request)
    {
        $query = PengeluaranModel::with(['barang', 'supplier']);

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Filter supplier
        if ($request->filled('supplier')) {
            $query->whereHas('supplier', function($q) use ($request) {
                $q->where('kodeSupplier', $request->supplier);
            });
        }

        $data = $query->orderBy('tanggal')->get();
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();

        // Hitung total pengeluaran dengan CAST ke DECIMAL
        $totalPengeluaran = $query->sum(DB::raw('CAST(totalHarga AS DECIMAL(12,3))'));

        return view('laporan.pengeluaran', [
            'data' => $data,
            'supplierList' => $supplierList,
            'totalPengeluaran' => $totalPengeluaran // Kirim ke view
        ]);
    }

    public function laporanPengeluaranPDF(Request $request)
    {
        $query = PengeluaranModel::with(['barang', 'supplier']);

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Filter supplier
        if ($request->filled('supplier')) {
            $query->whereHas('supplier', function($q) use ($request) {
                $q->where('kodeSupplier', $request->supplier);
            });
        }

        $data = $query->orderBy('tanggal')->get();
        $supplierList = SupplierModel::orderBy('namaSupplier')->get();

        // Hitung total pengeluaran untuk PDF
        $totalPengeluaran = $query->sum(DB::raw('CAST(totalHarga AS DECIMAL(12,3))'));

        $pdf = Pdf::loadView('laporan.pengeluaran_pdf', [
            'data' => $data,
            'supplierList' => $supplierList,
            'totalPengeluaran' => $totalPengeluaran // Kirim ke PDF
        ]);

        return $pdf->download('laporan_pengeluaran_'.date('YmdHis').'.pdf');
    }
}
