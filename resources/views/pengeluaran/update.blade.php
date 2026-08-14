@extends('layouts.admin')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Edit Data Pengeluaran Belanja</h3>
                    <div class="card-tools">
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <!-- Kode Belanja -->
                                <div class="form-group">
                                    <label for="kodeBelanja">Kode Belanja</label>
                                    <input type="text" class="form-control @error('kodeBelanja') is-invalid @enderror"
                                        id="kodeBelanja" name="kodeBelanja"
                                        value="{{ old('kodeBelanja', $pengeluaran->kodeBelanja) }}"
                                        readonly>
                                    @error('kodeBelanja')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <!-- Tanggal -->
                                <div class="form-group">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="text" class="form-control @error('tanggal') is-invalid @enderror datepicker"
                                        id="tanggal" name="tanggal"
                                        value="{{ old('tanggal', \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d-m-Y')) }}"
                                        placeholder="dd-mm-yyyy" required
                                        autocomplete="off">
                                    @error('tanggal')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <!-- Nama Barang -->
                                <div class="form-group">
                                    <label for="namaBarang">Nama Barang</label>
                                    <select class="form-control @error('namaBarang') is-invalid @enderror"
                                            id="namaBarang" name="namaBarang" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($stok as $item)
                                            <option value="{{ $item->id }}"
                                                {{ (old('namaBarang', $pengeluaran->namaBarang) == $item->id) ? 'selected' : '' }}>
                                                {{ $item->namaBarang }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('namaBarang')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <!-- Supplier -->
                                <div class="form-group">
                                    <label for="supplier_id">Supplier</label>
                                    <select class="form-control @error('supplier_id') is-invalid @enderror"
                                            id="supplier_id" name="supplier_id">
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach ($supplierList as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                {{ (old('supplier_id', $pengeluaran->kodeSupplier) == $supplier->id ? 'selected' : '' )}}>
                                                {{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Jumlah Beli -->
                                <div class="form-group">
                                    <label for="jumlahBeli">Jumlah Beli</label>
                                    <input type="number" class="form-control @error('jumlahBeli') is-invalid @enderror"
                                           id="jumlahBeli" name="jumlahBeli"
                                           value="{{ old('jumlahBeli', $pengeluaran->jumlahBeli) }}" min="1" required>
                                    @error('jumlahBeli')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <!-- Harga Satuan -->
                                <div class="form-group">
                                <label for="harga">Harga Satuan (Rp)</label>
                                <input type="text" class="form-control @error('harga') is-invalid @enderror"
                                    id="harga" name="harga"
                                    value="{{ number_format(old('harga', $pengeluaran->harga), 0, '', '.') }}"
                                    pattern="[0-9]+([\.,][0-9]{1,3})?"
                                    title="Format: 4500 atau 4.500 atau 4.550"
                                    required>
                                @error('harga')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="totalHarga">Total Harga (Rp)</label>
                                <input type="text" class="form-control" id="totalHarga"
                                    value="{{ number_format($pengeluaran->totalHarga, 0, '', '.') }}" readonly>
                            </div>
                            </div>
                        </div>

                        <div class="form-group text-right mt-4">
                            <button type="reset" class="btn btn-danger">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Script untuk menghitung total harga otomatis
    $(document).ready(function() {
    // Format input harga saat ketik
    $('#harga').on('input', function() {
        // Hapus semua karakter non-digit
        let value = $(this).val().replace(/[^\d]/g, '');

        // Format dengan titik sebagai pemisah ribuan
        if (value.length > 0) {
            value = parseInt(value).toString();
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        $(this).val(value);

        // Hitung total harga
        hitungTotalHarga();
    });

    // Hitung total harga
    function hitungTotalHarga() {
        const harga = parseInt($('#harga').val().replace(/\./g, '')) || 0;
        const jumlah = parseInt($('#jumlahBeli').val()) || 0;
        const total = harga * jumlah;

        // Format total harga dengan pemisah ribuan
        $('#totalHarga').val(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
    }

    // Hitung saat jumlah beli berubah
    $('#jumlahBeli').on('input', hitungTotalHarga);

    // Format harga sebelum submit
    $('form').submit(function() {
        // Hapus titik sebelum disimpan ke database
        const harga = $('#harga').val().replace(/\./g, '');
        $('#harga').val(harga);

        const total = $('#totalHarga').val().replace(/\./g, '');
        $('#totalHarga').val(total);
    });
});
</script>
@endsection

@endsection
