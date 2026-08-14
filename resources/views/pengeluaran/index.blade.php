@extends('layouts.admin')

@section('title', 'Pengeluaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">

            <!-- Filter Pencarian -->
            <div class="card shadow-sm mb-4 mt-3">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('pengeluaran.index') }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label small text-muted mb-1">Bulan</label>
                                    <select class="form-control form-control-sm" name="bulan">
                                        <option value="">-- Semua Bulan --</option>
                                        @foreach(range(1, 12) as $month)
                                            <option value="{{ $month }}" {{ request('bulan') == $month ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create()->month($month)->isoFormat('MMMM') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="form-label small text-muted mb-1">Tahun</label>
                                    <select class="form-control form-control-sm" name="tahun">
                                        <option value="">-- Tahun --</option>
                                        @foreach(range(date('Y')-5, date('Y')) as $year)
                                            <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label small text-muted mb-1">Supplier</label>
                                    <select class="form-control form-control-sm" name="supplier">
                                        <option value="">-- Semua Supplier --</option>
                                        @foreach($supplierList as $supplier)
                                            <option value="{{ $supplier->kodeSupplier }}"
                                                {{ request('supplier') == $supplier->kodeSupplier ? 'selected' : '' }}>
                                                {{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                                <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary btn-sm ml-1">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                            <div class="col-md-2 text-right">
                                <a href="{{ route('pengeluaran.create') }}" class="btn btn-sm btn-success mr-2">
                                    <i class="fas fa-plus"></i> Tambah Data
                                </a>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-2">
                                <a href="{{ route('laporan.pengeluaran', [
                                    'bulan' => request('bulan'),
                                    'tahun' => request('tahun'),
                                    'supplier' => request('supplier')
                                ]) }}" class="btn btn-secondary btn-sm">
                                    <i class="nav-icon fas fa-file-alt mr-1"></i> Cetak Laporan
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Data Pengeluaran Belanja</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(request()->has('bulan') || request()->has('supplier'))
                        <div class="alert alert-info mb-3">
                            Menampilkan data dengan filter:
                            @if(request('bulan'))
                                Bulan {{ \Carbon\Carbon::create()->month(request('bulan'))->isoFormat('MMMM') }},
                            @endif
                            @if(request('tahun'))
                                Tahun {{ request('tahun') }},
                            @endif
                            @if(request('supplier'))
                                Supplier: {{ $supplierList->firstWhere('kodeSupplier', request('supplier'))->namaSupplier ?? '' }}
                            @endif
                            <a href="{{ route('pengeluaran.index') }}" class="float-right">Hapus filter</a>
                        </div>
                        @endif

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                {{-- <th>Kode Belanja</th> --}}
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Jumlah Beli</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengeluaran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                {{-- <td>{{ $item->kodeBelanja }}</td> --}}
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                {{-- <td>{{ $item->tanggal->format('d-m-Y') }}</td> --}}
                                <td>{{ $item->barang->namaBarang ?? '-' }}</td>
                                <td>{{ $item->supplier->namaSupplier ?? '-' }}</td>
                                <td>{{ $item->jumlahBeli }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->totalHarga, 0, ',', '.') }}</td>
                                <td>

                                    <a href="{{ route('pengeluaran.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                         @if ($pengeluaran->total() > 10)
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Menampilkan {{ $pengeluaran->firstItem() }} - {{ $pengeluaran->lastItem() }} dari {{ $pengeluaran->total() }} data
                        </div>
                        <div>
                            {{ $pengeluaran->links('pagination::bootstrap-4') }}
                        </div>      
                        @endif           
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
