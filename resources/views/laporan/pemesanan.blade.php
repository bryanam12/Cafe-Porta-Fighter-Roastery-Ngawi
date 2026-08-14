@extends('layouts.admin')

@section('title', 'Form Laporan Penjualan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    {{-- <h3 class="card-title font-weight-bold">Form Laporan Penjualan </h3> --}}
                    <div class="card-tools">
                        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('laporan.pemesanan.pdf', [
                                'bulan' => request('bulan'),
                                'tahun' => request('tahun'),
                                'kasir' => request('kasir')
                            ]) }}" class="btn btn-outline-secondary">
                            <i class=" fas fa-file-pdf mr-1"></i> Export PDF
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Header Laporan -->
                    <div class="report-header text-center mb-4">
                        <h2>LAPORAN PENJUALAN</h2>
                        <h4>Porta Fighter Roastery</h4>
                        <p class="mb-0">Jl. Brawijaya No.13, Kerek, Margomulyo</p>
                        <p>Telp: (021) 12345678</p>

                        <!-- Informasi Periode Laporan -->
                        <div class="period-info bg-light p-2 mb-3 border rounded">
                        <h5 class="font-weight-bold mb-1">PERIODE LAPORAN</h5>
                        <p class="mb-0">
                            <!-- Filter Bulan -->
                            @if(request()->has('bulan') && request('bulan') != '')
                                Bulan: {{ [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ][request('bulan')] }}
                            @else
                                Bulan: Semua Bulan
                            @endif

                            <!-- Filter Tahun -->
                            @if(request()->has('tahun') && request('tahun') != '')
                                | Tahun: {{ request('tahun') }}
                            @else
                                | Tahun: Semua Tahun
                            @endif

                            <!-- Filter Kasir -->
                            @if(request()->has('kasir') && request('kasir') != '')
                                | Kasir: {{ request('kasir') }}
                            @endif
                        </p>
                        <p class="mb-0">Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
                        {{-- <p class="mb-0">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p> --}}
                    </div>
                    </div>

                    <!-- Informasi Filter yang Digunakan (Hanya ditampilkan di layar, tidak saat print) -->
                    @if(request()->has('bulan') || request()->has('tahun') || request()->has('kasir'))
                        <div class="alert alert-info mb-4 d-print-none">
                            <h5><i class="icon fas fa-info-circle"></i> Filter yang Digunakan:</h5>
                            <ul>
                                @if(request()->has('bulan') && request('bulan') != '')
                                <li>Bulan: {{ [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ][request('bulan')] }}</li>
                                @endif
                                @if(request()->has('tahun') && request('tahun') != '')
                                <li>Tahun: {{ request('tahun') }}</li>
                                @endif
                                @if(request()->has('kasir') && request('kasir') != '')
                                <li>Kasir: {{ request('kasir') }}</li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nomor Pemesanan</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Diskon</th>
                                <th>Total Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->nomor_pesanan }}</td>
                                <td>{{ $item->nama_pemesan }}</td>
                                <td>{{ $item->nama_kasir ?? '-' }}</td>
                                <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $item->diskon ? $item->diskon.'%' : '-' }}</td>
                                <td>Rp {{ number_format($item->total_harga - ($item->total_harga * ($item->diskon ?? 0) / 100), 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">Total Keseluruhan:</th>
                                <th colspan="3">
                                    Rp {{ number_format($data->sum('total_akhir'), 0, ',', '.' )}} <!-- Pakai total_akhir, bukan total_harga -->
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .card, .card * {
            visibility: visible;
        }
        .card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
        }
        .card-header, .card-tools, .d-print-none {
            display: none !important;
        }
        .report-header {
            margin-bottom: 20px;
        }
        .report-header h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-header h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .report-header p {
            font-size: 14px;
            margin-bottom: 2px;
        }
        .period-info {
            font-size: 14px;
        }
    }

    .report-header {
        margin-bottom: 30px;
    }
    .report-header h2 {
        font-weight: bold;
        color: #333;
    }
    .period-info {
        margin-top: 15px;
    }
</style>
@endsection
