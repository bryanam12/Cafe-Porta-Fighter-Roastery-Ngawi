<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran - Porta Fighter Roastery</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header h4 { margin: 5px 0 0 0; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 14px; }
        .period-info { background: #f5f5f5; padding: 8px; border: 1px solid #ddd; text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN PEMBAYARAN</h2>
    <h4>Porta Fighter Roastery</h4>
    <p>Jl. Brawijaya No.13, Kerek, Margomulyo</p>
    <p>Telp: (021) 12345678</p>
</div>

<div class="period-info">
    <strong>PERIODE:</strong>
    @if($tanggal_awal && $tanggal_akhir)
        {{ \Carbon\Carbon::parse($tanggal_awal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d/m/Y') }}
    @else
        Semua Tanggal
    @endif

    @if($metode)
        | Metode: {{ strtoupper($metode) }}
    @endif

    <br>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}
</div>

<table>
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
        @foreach($pembayaran as $p)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $p->nomor_pesanan }}</td>
            <td class="text-center">{{ strtoupper($p->metode_pembayaran) }}</td>
            <td class="text-right">Rp {{ number_format($p->total_akhir, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($p->kembalian, 0, ',', '.') }}</td>
            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
