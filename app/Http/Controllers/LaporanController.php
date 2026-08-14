<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengeluaranModel;
use App\Models\PesananModel;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTime;

class LaporanController extends Controller
{
    // Menampilkan halaman pemilihan laporan
    public function index()
    {
        return view('laporan.index');
    }

    public function pengeluaran(Request $request)
    {
        $periode = $request->periode;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = PengeluaranModel::query();

        if ($periode == 'bulan') {
            // Filter bulanan
            $query->whereMonth('tanggal', $bulan)
                  ->whereYear('tanggal', $tahun);
            $title = "Laporan Pengeluaran Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
        } else {
            // Filter mingguan
            $minggu = $request->minggu;
            $startDate = Carbon::createFromDate($tahun, $bulan, 1)
                ->startOfWeek()
                ->addWeeks($minggu - 1);
            $endDate = $startDate->copy()->endOfWeek();

            $query->whereBetween('tanggal', [$startDate, $endDate]);
            $title = "Laporan Pengeluaran Minggu ke-$minggu Bulan " . DateTime::createFromFormat('!m', $bulan)->format('F') . " $tahun";
        }

        $data = $query->get();

        return view('laporan.pengeluaran', compact('data', 'title'));
    }

    public function harian(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());

        $pesanan = PesananModel::whereDate('created_at', $tanggal)->get();
        $pengeluaran = PengeluaranModel::whereDate('tanggal', $tanggal)->get();

        return view('laporan.harian', compact('tanggal', 'pesanan', 'pengeluaran'));
    }

    public function bulanan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $pesanan = PesananModel::whereMonth('created_at', $bulan)
                              ->whereYear('created_at', $tahun)
                              ->get();
        $pengeluaran = PengeluaranModel::whereMonth('tanggal', $bulan)
                                      ->whereYear('tanggal', $tahun)
                                      ->get();

        return view('laporan.bulanan', compact('bulan', 'tahun', 'pesanan', 'pengeluaran'));
    }

    public function pembayaran(Request $request)
    {
        $query = PesananModel::query();

        // Filter berdasarkan tanggal (range)
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        // Filter berdasarkan metode pembayaran
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $pembayaran = $query->latest()->get();

        return view('laporan.pembayaran', [
            'pembayaran' => $pembayaran,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
            'metode' => $request->metode,
        ]);
    }

    public function cetakPengeluaran(Request $request)
{
    $periode = $request->periode;
    $bulan = $request->bulan;
    $tahun = $request->tahun;
    $supplier = $request->supplier;

    $query = PengeluaranModel::with(['barang', 'supplier']);

    if ($periode === 'bulan') {
        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }
    } elseif ($periode === 'minggu') {
        $minggu = $request->minggu;
        if ($minggu && $bulan && $tahun) {
            $startDate = Carbon::createFromDate($tahun, $bulan, 1)
                ->startOfWeek()
                ->addWeeks($minggu - 1);
            $endDate = $startDate->copy()->endOfWeek();
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }
    }

    if ($supplier) {
        $query->where('kodeSupplier', $supplier);
    }

    $data = $query->get();
    $totalPengeluaran = $data->sum('totalHarga');

    $supplierList = \App\Models\SupplierModel::all();

    $pdf = Pdf::loadView('laporan.cetak_pengeluaran', compact(
        'data', 'totalPengeluaran', 'supplierList'
    ))->setPaper('a4', 'portrait');

    return $pdf->stream('laporan_pengeluaran.pdf');
}

public function cetakPembayaran(Request $request)
{
    $query = PesananModel::query();

    if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
        $query->whereBetween('created_at', [
            $request->tanggal_awal . ' 00:00:00',
            $request->tanggal_akhir . ' 23:59:59'
        ]);
    }

    if ($request->filled('metode')) {
        $query->where('metode_pembayaran', $request->metode);
    }

    $pembayaran = $query->latest()->get();

    return Pdf::loadView('laporan.cetak_pembayaran', [
        'pembayaran' => $pembayaran,
        'tanggal_awal' => $request->tanggal_awal,
        'tanggal_akhir' => $request->tanggal_akhir,
        'metode' => $request->metode,
    ])->setPaper('A4', 'portrait')->stream('laporan_pembayaran.pdf');
}


}