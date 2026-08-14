@extends('layouts.admin')

@section('title', 'Tambah Stok')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Tambah Stok Baru</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('stok.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Kode Barang</label>
                                    <input type="hidden" name="kodeBarang" value="BR{{ str_pad(($lastId ?? 0) + 1, 3, '0', STR_PAD_LEFT) }}">
                                        <div class="form-control">BR{{ str_pad(($lastId ?? 0) + 1, 3, '0', STR_PAD_LEFT) }}</div>
                                    <small class="text-muted">Kode barang akan otomatis digenerate sistem (format: BR001, BR002, dst)</small>
                                    @error('kodeBarang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="namaBarang" class="form-control @error('namaBarang') is-invalid @enderror"
                                       value="{{ old('namaBarang') }}" required>
                                @error('namaBarang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mt-3">
                                <label class="form-label">Jumlah Stok</label>
                                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                                       value="{{ old('jumlah', 0) }}" min="0" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mt-3">
                                <label class="form-label">Stok Minimum</label>
                                <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
                                       value="{{ old('stok_minimum', 0) }}" min="0">
                                @error('stok_minimum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="satuan">Satuan</label>
                                <select class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="karton" {{ old('satuan') == 'karton' ? 'selected' : '' }}>Karton</option>
                                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="botol" {{ old('satuan') == 'botol' ? 'selected' : '' }}>Botol</option>
                                    <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>Box</option>
                                    <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>Pack</option>
                                </select>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label for="kodeSupplier">Supplier</label>
                                <select class="form-control @error('kodeSupplier') is-invalid @enderror"
                                        id="kodeSupplier" name="kodeSupplier">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach ($supplierList as $supplier)
                                        <option value="{{ $supplier->kodeSupplier }}"
                                            {{ old('kodeSupplier') == $supplier->kodeSupplier ? 'selected' : '' }}>
                                            {{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kodeSupplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                            <div class="col-md-12 d-flex justify-content-end mt-4 ">
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="fas fa-save me-1"></i> Simpan
                                </button>
                                <a href="{{ route('stok.index') }}" class="btn btn-secondary ms-2">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
