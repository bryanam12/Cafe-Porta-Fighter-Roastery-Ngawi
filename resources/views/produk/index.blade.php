@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <!-- Filter Pencarian -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('produk.index') }}">
                        <div class="row g-3 align-items-end">  <!-- Changed g-2 to g-3 for more vertical spacing -->
                            <div class="col-md-4">
                                <div class="form-group mb-0">  <!-- Added form-group wrapper -->
                                    <label class="form-label small text-muted mb-1">Nama Produk</label>  <!-- Added mb-1 -->
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="namaProduk" class="form-control border-start-0"
                                            placeholder="Ketik nama produk..." value="{{ request('namaProduk') }}">
                                        <span class="input-group-text bg-transparent border-start-0">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">  <!-- Added mb-0 to remove default margin -->
                                    <label for="kategori_filter" class="form-label small text-muted mb-1">Kategori</label>  <!-- Made consistent with Nama Produk -->
                                    <select class="form-control form-control-sm @error('kategori') is-invalid @enderror"
                                            id="kategori_filter" name="kategori">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($kategoriList as $kategori)
                                            <option value="{{ $kategori->kodeKategori }}"
                                                {{ request('kategori') == $kategori->kodeKategori ? 'selected' : '' }}>
                                                {{ $kategori->kodeKategori }} - {{ $kategori->kategoriProduk }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori')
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
                                    <a href="{{ route('produk.create') }}" class="btn btn-success btn-sm flex-grow-1" title="Tambah Produk Baru">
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
                    <h3 class="card-title font-weight-bold">Daftar Menu</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produkList as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kodeProduk }}</td>
                                <td>{{ $item->namaProduk }}</td>
                                <td>{{ $item->kategoriRelasi->kategoriProduk ?? 'N/A' }}</td>
                                {{-- <td>{{ $item->kategori }}</td> --}}
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline;">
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
                   <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Menampilkan {{ $produkList->firstItem() }} - {{ $produkList->lastItem() }} dari {{ $produkList->total() }} data
                        </div>
                        <div>
                            {{ $produkList->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
