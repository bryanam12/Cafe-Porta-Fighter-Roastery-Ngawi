<?php

namespace App\Http\Controllers;

use App\Models\Product;           // Nama model misal: Product
use App\Models\PesananDetail;
use App\Models\PesananModel;
use App\Models\PengeluaranModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

 

class DashboardController extends Controller
{
    public function index(Request $request)
{
    // Hitung statistik utama
    $todayRevenue = PesananModel::whereDate('created_at', today())->sum('total_akhir');
    $todayOrders = PesananModel::whereDate('created_at', today())->count();
    $monthlyExpenses = PengeluaranModel::whereMonth('tanggal', now()->month)
                        ->whereYear('tanggal', now()->year)
                        ->sum('totalHarga');
    $monthlyRevenue = PesananModel::whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year)
                      ->sum('total_akhir');
    $grossProfit = $monthlyRevenue - $monthlyExpenses;

    // Data untuk grafik
    $revenueExpenseChart = $this->getRevenueExpenseChartData();

    // Data lainnya
    $recentOrders = PesananModel::latest()->take(5)->get();
    $recentExpenses = PengeluaranModel::with('barang')->latest()->take(5)->get();
    // Di dalam method index()
    $month = $request->input('month', now()->month);
    $year  = $request->input('year',  now()->year);

    // Statistik utama … (sama seperti sebelumnya)

    // Top 5 produk terlaris pada bulan & tahun terpilih
    $topProducts = DB::table('pesanan_detail')
        ->join('produk', 'pesanan_detail.kode_produk', '=', 'produk.kodeProduk')
        ->select(
            'produk.namaProduk AS nama_produk',
            DB::raw('SUM(pesanan_detail.jumlah) AS total_terjual')
        )
        ->whereMonth('pesanan_detail.created_at', $month)
        ->whereYear('pesanan_detail.created_at',  $year)
        ->groupBy('produk.kodeProduk', 'produk.namaProduk')
        ->orderByDesc('total_terjual')
        ->take(5)
        ->get();

    // Siapkan labels & values
    $labels = $topProducts->pluck('nama_produk');
    $values = $topProducts->pluck('total_terjual');


    // Top 5 produk berdasarkan stok (stok terbanyak)
   $topStocks = DB::table('stok')
    ->select('namaBarang AS nama_produk', 'jumlah AS stok')
    ->orderByDesc('jumlah')
    // ->take(5)
    ->get();


    $stokLabels = $topStocks->pluck('nama_produk');
$stokValues = $topStocks->pluck('stok');


    return view('layouts.dashboard', compact(
        'todayRevenue', 'todayOrders', 'monthlyExpenses',
        'grossProfit', 'recentOrders', 'recentExpenses',
        'labels', 'values', 'month', 'year',
        'stokLabels', 'stokValues'
    ));


}

private function getRevenueExpenseChartData()
{
    $labels = [];
    $revenueData = [];
    $expenseData = [];

    for ($i = 29; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $labels[] = $date->format('d M');

        $revenueData[] = PesananModel::whereDate('created_at', $date)
                          ->sum('total_akhir');

        $expenseData[] = PengeluaranModel::whereDate('tanggal', $date)
                          ->sum('totalHarga');
    }

    return [
        'labels' => $labels,
        'revenue' => $revenueData,
        'expense' => $expenseData
    ];
}
}
