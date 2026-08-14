@extends('layouts.admin')

@section('title', 'Supplier')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">



            <!-- Filter Pencarian -->
            <div class="card shadow-sm mb-4 mt-3">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('supplier.index') }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Nama Supplier</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="namaSupplier" class="form-control border-start-0"
                                           placeholder="Ketik nama supplier..." value="{{ request('namaSupplier') }}">
                                    <span class="input-group-text bg-transparent border-start-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label class="form-label small text-muted mb-1">Supply Barang</label>
                                    <select class="form-control form-control-sm" name="barang">
                                        <option value="">-- Semua Barang --</option>
                                        @foreach($barangList as $barang)
                                            <option value="{{ $barang }}" {{ request('barang') == $barang ? 'selected' : '' }}>
                                                {{ $barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex">  <!-- Tanpa gap, menggunakan margin manual -->
                                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 me-3">  <!-- me-2 = margin end 0.5rem -->
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex">  <!-- Tanpa gap, menggunakan margin manual -->
                                    <a href="{{ route('supplier.create') }}" class="btn btn-success btn-sm flex-grow-1" title="Tambah Produk Baru">
                                        <i class="fas fa-plus me-1"></i> Tambah
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Daftar Supplier Bahan Baku</h3>
                </div>
                <div class="card-body">
                    @if ($suppliers->isEmpty())
                        <div class="alert alert-info">Tidak ada data supplier ditemukan</div>
                    @else
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Supplier</th>
                                    <th>Nama Supplier</th>
                                    <th>Alamat</th>
                                    <th>Kontak</th>
                                    <th>Supply Barang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suppliers as $supplier)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $supplier->kodeSupplier }}</td>
                                    <td>{{ $supplier->namaSupplier }}</td>
                                    <td>{{ Str::limit($supplier->alamat, 30) }}</td>
                                    <td>{{ $supplier->kontak }}</td>
                                    <td>{{ $supplier->barang }}</td>
                                    <td>
                                        <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                             @if ($suppliers->total() > 10)
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Menampilkan {{ $suppliers->firstItem() }} - {{ $suppliers->lastItem() }} dari {{ $suppliers->total() }} data
                        </div>
                        <div>
                            {{ $suppliers->links('pagination::bootstrap-4') }}
                        </div>
                        @endif  
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
