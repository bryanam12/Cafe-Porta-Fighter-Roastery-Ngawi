<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengeluaran - Porta Fighter Roastery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header h4 {
            margin: 5px 0 0 0;
            font-size: 16px;
        }
        .header p {
            margin: 2px 0;
            font-size: 14px;
        }
        .period-info {
            background-color: #f5f5f5;
            padding: 8px;
            border: 1px solid #ddd;
            margin: 10px 0;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        .signature {
            width: 200px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header Laporan -->
    <div class="header">
        <h2>LAPORAN PENGELUARAN</h2>
        <h4>Porta Fighter Roastery</h4>
        <p>Jl. Brawijaya No.13, Kerek, Margomulyo</p>
        <p>Telp: (021) 12345678</p>

        <!-- Informasi Periode Laporan -->
        <div class="period-info">
            <h5 style="margin: 0 0 5px 0; font-weight: bold;">PERIODE LAPORAN</h5>
            <p style="margin: 0;">
                <!-- Filter Bulan -->
                @if(request()->has('bulan') && request('bulan') != '')
                    Bulan: {{ \Carbon\Carbon::create()->month(request('bulan'))->isoFormat('MMMM') }}
                @else
                    Bulan: Semua Bulan
                @endif

                <!-- Filter Tahun -->
                @if(request()->has('tahun') && request('tahun') != '')
                    | Tahun: {{ request('tahun') }}
                @else
                    | Tahun: Semua Tahun
                @endif

                <!-- Filter Supplier -->
                @if(request()->has('supplier') && request('supplier') != '')
                    | Supplier: {{ $supplierList->firstWhere('kodeSupplier', request('supplier'))->namaSupplier ?? request('supplier') }}
                @endif
            </p>
            <p class="mb-0">Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
            {{-- <p style="margin: 5px 0 0 0;">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p> --}}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="20%">Nama Barang</th>
                <th width="20%">Supplier</th>
                <th width="10%">Jumlah Beli</th>
                <th width="15%">Harga Satuan</th>
                <th width="20%">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $item->barang->namaBarang ?? '-' }}</td>
                <td>{{ $item->supplier->namaSupplier ?? '-' }}</td>
                <td class="text-center">{{ $item->jumlahBeli }}</td>
                <td>Rp {{ number_format($item->harga, 2, ',', '.') }}</td>
                <td>Rp {{ number_format($item->totalHarga, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total Keseluruhan:</th>
                <th class="text-right">
                    Rp {{ number_format($totalPengeluaran, 2, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    <!-- Footer dengan tanda tangan -->
    {{-- <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <br><br><br>
            <p>(___________________)</p>
            <p>Manager</p>
        </div>
    </div> --}}
</body>
</html>
