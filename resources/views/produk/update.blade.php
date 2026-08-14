@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title" style="font-weight: bold">Edit Menu</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kodeProduk">Kode Produk</label>
                                    <input type="text" class="form-control"
                                           id="kodeProduk" value="{{ $produk->kodeProduk }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="namaProduk">Nama Produk</label>
                                    <input type="text" class="form-control @error('namaProduk') is-invalid @enderror"
                                           id="namaProduk" name="namaProduk"
                                           value="{{ old('namaProduk', $produk->namaProduk) }}" required>
                                    @error('namaProduk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategori">Kategori</label>
                                        <select class="form-control @error('kategori') is-invalid @enderror"
                                                id="kategori" name="kategori" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($kategoriList as $kategori)
                                                <option value="{{ $kategori->kodeKategori }}"
                                                    {{ old('kategori', $produk->kategori) == $kategori->kodeKategori ? 'selected' : '' }}>
                                                    {{ $kategori->kodeKategori }} - {{ $kategori->kategoriProduk }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harga">Harga</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                               id="harga" name="harga"
                                               value="{{ old('harga', $produk->harga) }}" min="0" required>
                                        @error('harga')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">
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
