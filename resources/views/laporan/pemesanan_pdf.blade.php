<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-header h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-header h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .report-header p {
            font-size: 14px;
            margin-bottom: 2px;
        }
        .period-info {
            font-size: 14px;
            background-color: #f8f9fa;
            padding: 8px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tfoot th {
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Header Laporan -->
    <div class="report-header">
        <h2>LAPORAN PENJUALAN</h2>
        <h4>Porta Fighter Roastery</h4>
        <p class="mb-0">Jl. Brawijaya No.13, Kerek, Margomulyo</p>
        <p>Telp: (021) 12345678</p>

        <!-- Informasi Periode Laporan -->
        <div class="period-info">
            <h5 style="font-weight: bold; margin-bottom: 5px;">PERIODE LAPORAN</h5>
            <p style="margin-bottom: 5px;">
                @if(request()->has('bulan') && request('bulan') != '')
                    Bulan: {{ [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ][request('bulan')] }}
                @else
                    Bulan: Semua Bulan
                @endif

                @if(request()->has('tahun') && request('tahun') != '')
                    | Tahun: {{ request('tahun') }}
                @else
                    | Tahun: Semua Tahun
                @endif

                @if(request()->has('kasir') && request('kasir') != '')
                    | Kasir: {{ request('kasir') }}
                @endif
            </p>
            <p class="mb-0">Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
            {{-- <p style="margin-bottom: 0;">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p> --}}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor Pemesanan</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Diskon</th>
                <th>Total Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $item->nomor_pesanan }}</td>
                <td>{{ $item->nama_pemesan }}</td>
                <td>{{ $item->nama_kasir ?? '-' }}</td>
                <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                <td>{{ $item->diskon ? $item->diskon.'%' : '-' }}</td>
                {{-- <td>Rp {{ number_format($item->total_akhir ?? ($item->total_harga - ($item->total_harga * ($item->diskon ?? 0) / 100), 0, ',', '.') )}}</td> --}}
                <td>Rp {{ number_format($item->total_akhir, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
    <tr>
        <th colspan="5" class="text-right">Total Keseluruhan:</th>
        <th colspan="3">
            Rp {{ number_format($data->sum('total_akhir'), 0, ',', '.' )}} <!-- Pakai total_akhir, bukan total_harga -->
        </th>
    </tr>
</tfoot>
    </table>
</body>
</html>
