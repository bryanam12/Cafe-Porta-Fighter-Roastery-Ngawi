@extends('layouts.admin')

@section('title', 'Stok')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <!-- Filter Pencarian -->
            <div class="card shadow-sm mb-4 mt-3">
                <div class="card-body p-3 ">
                    <form method="GET" action="{{ route('stok.index') }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Nama Barang</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="namaBarang" class="form-control border-start-0"
                                        placeholder="Ketik nama barang..." value="{{ request('namaBarang') }}">
                                    <span class="input-group-text bg-transparent border-start-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label for="supplier_filter" class="form-label small text-muted mb-1">Supplier</label>
                                    <select class="form-control form-control-sm @error('supplier') is-invalid @enderror"
                                            id="supplier_filter" name="supplier">
                                        <option value="">-- Semua Supplier --</option>
                                        @foreach($supplierList as $supplier)
                                            <option value="{{ $supplier->kodeSupplier }}"
                                                {{ request('supplier') == $supplier->kodeSupplier ? 'selected' : '' }}>
                                                {{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                    <a href="{{ route('stok.create') }}" class="btn btn-success btn-sm flex-grow-1" title="Tambah Produk Baru">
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
                    <h3 class="card-title font-weight-bold">Daftar Stok</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Supplier</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah Stok</th>
                                    <th>Stok Minimum</th>
                                    <th>Satuan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stokList as $item)
                                <tr class="{{ $item->jumlah < $item->stok_minimum ? 'table-danger' : '' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->supplier->namaSupplier ?? '-' }}</td> <!-- Perbaikan di sini -->
                                    <td>{{ $item->namaBarang }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>{{ $item->stok_minimum }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>
                                        @if($item->jumlah < $item->stok_minimum)
                                            <span class="badge bg-danger">Stok Rendah</span>
                                        @else
                                            <span class="badge bg-success">Normal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('stok.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('stok.destroy', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus stok ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                             @if ($stokList->total() > 10)
                                     <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Menampilkan {{ $stokList->firstItem() }} - {{ $stokList->lastItem() }} dari {{ $stokList->total() }} data
                        </div>
                        <div>
                            {{ $stokList->links('pagination::bootstrap-4') }}
                        </div>  
                        @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
