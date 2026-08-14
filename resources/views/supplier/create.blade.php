@extends('layouts.admin')

@section('title', 'Tambah Supplier')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title" style="font-weight: bold">Tambah Supplier Baru</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('supplier.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kodeSupplier">Kode Supplier</label>
                                    <input type="text" class="form-control"
                                           id="kodeSupplier" name="kodeSupplier"
                                           value="SP{{ str_pad(($lastId ?? 0) + 1, 3, '0', STR_PAD_LEFT) }}"
                                           readonly>
                                    <small class="text-muted">Kode supplier akan otomatis terisi</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="namaSupplier">Nama Supplier</label>
                                    <input type="text" class="form-control @error('namaSupplier') is-invalid @enderror"
                                           id="namaSupplier" name="namaSupplier" value="{{ old('namaSupplier') }}" required>
                                    @error('namaSupplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror"
                                              id="alamat" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kontak">Kontak</label>
                                    <input type="text" class="form-control @error('kontak') is-invalid @enderror"
                                           id="kontak" name="kontak" value="{{ old('kontak') }}" required>
                                    @error('kontak')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="barang">Barang yang Disupply</label>
                                    <input type="text" class="form-control @error('barang') is-invalid @enderror"
                                           id="barang" name="barang" value="{{ old('barang') }}" required>
                                    @error('barang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
