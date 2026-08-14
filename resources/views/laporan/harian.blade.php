@extends('layouts.admin')
@section('title', 'Laporan Harian')

@section('content')
<div class="container-fluid">
    <h3>Laporan Harian ({{ $tanggal }})</h3>

    <form method="GET" class="mb-3">
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" style="max-width: 200px; display: inline-block;">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </form>

    <h5>Data Pesanan</h5>
    <table class="table table-bordered">
        <thead><tr><th>No</th><th>Nomor Pesanan</th><th>Total Akhir</th><th>Tanggal</th></tr></thead>
        <tbody>
            @foreach($pesanan as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nomor_pesanan }}</td>
                <td>Rp {{ number_format($p->total_akhir, 0, ',', '.') }}</td>
                <td>{{ $p->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h5>Data Pengeluaran</h5>
    <table class="table table-bordered">
        <thead><tr><th>No</th><th>Kode</th><th>Total</th><th>Tanggal</th></tr></thead>
        <tbody>
            @foreach($pengeluaran as $e)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $e->kodeBelanja }}</td>
                <td>Rp {{ number_format($e->totalHarga, 0, ',', '.') }}</td>
                <td>{{ $e->tanggal }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
