@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Tambah Data Pengeluaran Belanja</h3>
                    <div class="card-tools">
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengeluaran.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <!-- Kode Belanja -->
                                <div class="form-group">
                                    <label for="kodeBelanja">Kode Belanja</label>
                                    <input type="text" class="form-control @error('kodeBelanja') is-invalid @enderror"
                                        id="kodeBelanja" name="kodeBelanja"
                                        value="BL{{ str_pad(($lastId ?? 0) + 1, 3, '0', STR_PAD_LEFT) }}"
                                        readonly>
                                    @error('kodeBelanja')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="text-muted">Kode belanja akan otomatis terisi</small>
                                </div>

                                <!-- Tanggal -->
                                <div class="form-group">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="text" class="form-control @error('tanggal') is-invalid @enderror datepicker"
                                        id="tanggal" name="tanggal"
                                        value="{{ old('tanggal', \Carbon\Carbon::now()->format('d-m-Y')) }}"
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
                                            <option value="{{ $item->id }}" {{ old('namaBarang') == $item->id ? 'selected' : '' }}>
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
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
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
                                           value="{{ old('jumlahBeli') }}" min="1" required>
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
                                        value="{{ old('harga') }}"
                                        pattern="[0-9]+([\.,][0-9]{1,3})?"
                                        title="Format: 4500 atau 4.500 atau 4.550"
                                        required>
                                    @error('harga')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                {{-- <div class="form-group">
                                    <label for="totalHarga">Total Harga (Rp)</label>
                                    <input type="text" class="form-control" id="totalHarga" readonly>

                                </div> --}}
                            </div>
                        </div>

                        <div class="form-group text-right mt-4">
                            <button type="reset" class="btn btn-danger">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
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
    $(document).ready(function(){
    // Format input harga
    $('#harga').on('input', function() {
        // Hapus semua karakter non-digit kecuali titik
        let value = $(this).val().replace(/[^\d.]/g, '');

        // Pastikan hanya ada satu titik desimal
        let parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }

        // Batasi 3 digit setelah desimal
        if (parts.length > 1 && parts[1].length > 3) {
            value = parts[0] + '.' + parts[1].substring(0, 3);
        }

        $(this).val(value);
    });

    // Fungsi untuk menghitung total harga
    function hitungTotal() {
        const jumlah = parseFloat($('#jumlahBeli').val()) || 0;
        const harga = parseFloat($('#harga').val().replace('.', '')) || 0; // Hilangkan titik sebagai separator ribu
        const total = jumlah * harga;

        // Format tampilan total harga
        $('#totalHarga').val(total.toLocaleString('id-ID', {
            minimumFractionDigits: 3,
            maximumFractionDigits: 3
        }));
    }

    // Hitung saat pertama kali load
    hitungTotal();

    // Hitung saat ada perubahan input
    $('#jumlahBeli, #harga').on('input', hitungTotal);
});
</script>
@endsection

@endsection
