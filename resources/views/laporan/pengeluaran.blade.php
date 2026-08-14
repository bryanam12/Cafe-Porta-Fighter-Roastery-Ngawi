@extends('layouts.admin')

@section('title', 'Form Laporan Pengeluaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-tools">
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('laporan.pengeluaran.pdf', [
                                'bulan' => request('bulan'),
                                'tahun' => request('tahun'),
                                'supplier' => request('supplier')
                            ]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-pdf mr-1"></i> Export PDF
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Header Laporan -->
                    <div class="report-header text-center mb-4">
                        <h2>LAPORAN PENGELUARAN</h2>
                        <h4>Porta Fighter Roastery</h4>
                        <p class="mb-0">Jl. Brawijaya No.13, Kerek, Margomulyo</p>
                        <p>Telp: (021) 12345678</p>

                        <!-- Informasi Periode Laporan -->
                        <div class="period-info bg-light p-2 mb-3 border rounded">
                            <h5 class="font-weight-bold mb-1">PERIODE LAPORAN</h5>
                            <p class="mb-0">
                                <!-- Filter Bulan -->
                                @if(request()->has('bulan') && request('bulan') != '')
                                    Bulan: {{ \Carbon\Carbon::create()->month(request('bulan'))->isoFormat('MMMM') }}
                                @else
                                    Bulan: Semua Bulan
                                @endif

                                <!-- Filter Tahun -->
                                @if(request()->has('tahun') && request('tahun') != '')
                                    | Tahun: {{ request('tahun') }}
                                @else
                                    | Tahun: Semua Tahun
                                @endif

                                <!-- Filter Supplier -->
                                @if(request()->has('supplier') && request('supplier') != '')
                                    | Supplier: {{ $supplierList->firstWhere('kodeSupplier', request('supplier'))->namaSupplier ?? request('supplier') }}
                                @endif
                            </p>
                            <p class="mb-0">Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
                            {{-- <p class="mb-0">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p> --}}
                        </div>
                    </div>

                    <!-- Informasi Filter yang Digunakan (Hanya ditampilkan di layar, tidak saat print) -->
                    @if(request()->has('bulan') || request()->has('tahun') || request()->has('supplier'))
                        <div class="alert alert-info mb-4 d-print-none">
                            <h5><i class="icon fas fa-info-circle"></i> Filter yang Digunakan:</h5>
                            <ul>
                                @if(request()->has('bulan') && request('bulan') != '')
                                <li>Bulan: {{ \Carbon\Carbon::create()->month(request('bulan'))->isoFormat('MMMM') }}</li>
                                @endif
                                @if(request()->has('tahun') && request('tahun') != '')
                                <li>Tahun: {{ request('tahun') }}</li>
                                @endif
                                @if(request()->has('supplier') && request('supplier') != '')
                                <li>Supplier: {{ $supplierList->firstWhere('kodeSupplier', request('supplier'))->namaSupplier ?? request('supplier') }}</li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Jumlah Beli</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->barang->namaBarang ?? '-' }}</td>
                                <td>{{ $item->supplier->namaSupplier ?? '-' }}</td>
                                <td>{{ $item->jumlahBeli }}</td>
                                <!-- <td>Rp {{ $item->harga }}</td>
                                <td>Rp {{ $item->totalHarga }}</td> -->

                                {{-- <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td> --}}
                                {{-- <td class="text-right">Rp {{ number_format($item->totalHarga, 0, ',', '.') }}</td> --}}
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">Total Keseluruhan:</th>
                                <th class="text-right">
                                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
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
