@extends('layouts.admin')
@section('title', 'Laporan Pembayaran')

@section('content')
<div class="container-fluid">
    <h3>Laporan Pembayaran</h3>

    <form method="GET" class="mb-4 row g-3">
        <div class="col-md-3">
            <label for="tanggal_awal">Dari Tanggal</label>
            <input type="date" name="tanggal_awal" class="form-control"
                value="{{ request('tanggal_awal') }}">
        </div>
        <div class="col-md-3">
            <label for="tanggal_akhir">Sampai Tanggal</label>
            <input type="date" name="tanggal_akhir" class="form-control"
                value="{{ request('tanggal_akhir') }}">
        </div>
        <div class="col-md-3">
            <label for="metode">Metode Pembayaran</label>
            <select name="metode" class="form-control">
                <option value="">-- Semua --</option>
                <option value="cash" {{ request('metode') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ request('metode') == 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
        </div>
    </form>
    <form method="GET" action="{{ route('laporan.pembayaran.cetak') }}" target="_blank" class="mb-4">
        <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
        <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
        <input type="hidden" name="metode" value="{{ request('metode') }}">
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </button>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Pesanan</th>
                <th>Metode</th>
                <th>Total Akhir</th>
                <th>Nominal Bayar</th>
                <th>Kembalian</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaran as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nomor_pesanan }}</td>
                <td>{{ strtoupper($p->metode_pembayaran) }}</td>
                <td>Rp {{ number_format($p->total_akhir, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                <td>{{ $p->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
