<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
// use App\Models\KategoriModel;
use App\Models\ProdukModel;
// use App\Models\Pesanan;
// use App\Models\PesananDetail;
use App\Models\PesananModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $query = PesananModel::query()->with('details');

        // Filter bulan
        if ($request->has('bulan') && $request->bulan != '') {
            $query->whereMonth('created_at', $request->bulan);
        }

        // Filter tahun
        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('created_at', $request->tahun);
        }

        // Filter nama kasir
        if ($request->has('kasir') && $request->kasir != '') {
            $query->where('nama_kasir', 'like', '%' . $request->kasir . '%');
        }

        // Gunakan query yang sudah difilter
        $pesanan = $query->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view('pesanan.index', compact('pesanan'));
    }

    public function struk($id)
    {
        $pesanan = PesananModel::with('details')->findOrFail($id);
        return view('pesanan.struk', compact('pesanan'));
    }

    // }
    public function detail($id)
    {
        try {
            $pesanan = PesananModel::with('details')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'nomor_pesanan' => $pesanan->nomor_pesanan,
                    'nama_pemesan' => $pesanan->nama_pemesan,
                    'total_harga' => $pesanan->total_harga,
                    'nama_kasir' => $pesanan->nama_kasir,
                    'tanggal' => $pesanan->created_at->format('d/m/Y H:i'),
                    'diskon' => $pesanan->diskon,
                    'total_akhir' => $pesanan->total_akhir,
                    'metode_pembayaran' => $pesanan->metode_pembayaran,
                    'nominal_bayar' => $pesanan->nominal_bayar,
                    'kembalian' => $pesanan->kembalian,
                    'details' => $pesanan->details->map(function($detail) {
                        return [
                            'kode_produk' => $detail->kode_produk,
                            'nama_produk' => $detail->nama_produk,
                            'harga_satuan' => $detail->harga_satuan,
                            'jumlah' => $detail->jumlah,
                            'subtotal' => $detail->subtotal
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = ProdukModel::all();
        // $kategoriList = KategoriModel::all();
        return view('pesanan.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:100',
            'nama_kasir' => 'nullable|string|max:100',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'items' => 'required|array',
            'items.*.produk_id' => 'required|exists:produk,id',
            'items.*.jumlah' => 'required|integer|min:1'
        ]);

        // Generate nomor pesanan
        $nomorPesanan = 'ORD-' . Str::upper(Str::random(6)) . now()->format('Ymd');

        // Hitung total harga
        $totalHarga = 0;
        $items = [];

        foreach ($request->items as $item) {
            $produk = ProdukModel::find($item['produk_id']);
            $subtotal = $produk->harga * $item['jumlah'];

            $items[] = [
                'kode_produk' => $produk->kodeProduk,
                'nama_produk' => $produk->namaProduk,
                'harga_satuan' => $produk->harga,
                'jumlah' => $item['jumlah'],
                'subtotal' => $subtotal
            ];

            $totalHarga += $subtotal;
        }

        // Hitung diskon
        $diskonPercentage = $request->diskon ?? 0;
        $diskonAmount = ($totalHarga * $diskonPercentage) / 100;
        $totalAkhir = $totalHarga - $diskonAmount;

        // Simpan pesanan
        $pesanan = PesananModel::create([
            'nomor_pesanan' => $nomorPesanan,
            'nama_pemesan' => $request->nama_pemesan,
            'nama_kasir' => $request->nama_kasir,
            'total_harga' => $totalHarga,
            'diskon' => $diskonPercentage,
            'total_akhir' => $totalAkhir,
            'metode_pembayaran' => $request->metode_pembayaran,
            'nominal_bayar' => $request->nominal_bayar ?? null,
            'kembalian' => $request->kembalian ?? null
        ]);

        // Simpan detail pesanan
        $pesanan->details()->createMany($items);

        return redirect()->route('pesanan.create')
            ->with('success', 'Pesanan berhasil dibuat! Nomor Pesanan: ' . $nomorPesanan);
    }

    public function laporanPemesanan(Request $request)
    {
        $title = 'Laporan Pemesanan';

        $query = PesananModel::query();

        // Terapkan filter yang sama seperti di index
        if ($request->has('bulan') && $request->bulan != '') {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->has('kasir') && $request->kasir != '') {
            $query->where('nama_kasir', 'like', '%' . $request->kasir . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        return view('laporan.pemesanan', compact('title', 'data'));
    }


    public function generatePDF(Request $request)
    {
        $title = 'Laporan Pemesanan';

        $query = PesananModel::query();

        // Terapkan filter yang sama seperti di index
        if ($request->has('bulan') && $request->bulan != '') {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->has('kasir') && $request->kasir != '') {
            $query->where('nama_kasir', 'like', '%' . $request->kasir . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('laporan.pemesanan_pdf', [
            'title' => $title,
            'data' => $data
        ]);

        return $pdf->download('laporan-pemesanan.pdf');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
 * Remove the specified resource from storage.
 */
    public function destroy(string $id)
    {
        try {
            $pesanan = PesananModel::findOrFail($id);

            // Delete related details first
            $pesanan->details()->delete();

            // Then delete the order
            $pesanan->delete();

            return redirect()->route('pesanan.index')
                ->with('success', 'Pesanan berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Gagal menghapus pesanan: ' . $e->getMessage());
        }
    }
}
