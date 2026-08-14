@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Statistik Utama -->
    <div class="row">
        <!-- Total Pendapatan Hari Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    <p>Pendapatan Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="{{ route('pesanan.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Total Pesanan Hari Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $todayOrders }}</h3>
                    <p>Pesanan Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="{{ route('pesanan.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Total Pengeluaran Bulan Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rp {{ number_format($monthlyExpenses, 3, ',', '.') }}</h3>
                    <p>Pengeluaran Bulan Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <a href="{{ route('pengeluaran.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Laba Kotor Bulan Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($grossProfit, 0, ',', '.') }}</h3>
                    <p>Laba Kotor Bulan Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daftar Pesanan Terbaru -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">5 Pesanan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->nomor_pesanan }}</td>
                                    <td>{{ $order->nama_pemesan }}</td>
                                    <td>Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-success">Selesai</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Terakhir -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">5 Pembelian Stok Terakhir</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentExpenses as $expense)
                                <tr>
                                    <td>{{ $expense->kodeBelanja }}</td>
                                    <td>{{ $expense->barang->namaBarang ?? '-' }}</td>
                                    <td>{{ $expense->jumlahBeli }}</td>
                                    <td>Rp {{ number_format($expense->totalHarga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="form-inline mb-3">
    <label for="month" class="mr-2">Bulan:</label>
    <select name="month" id="month" class="form-control mr-4">
        @foreach(range(1,12) as $m)
        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
            {{ DateTime::createFromFormat('!m',$m)->format('F') }}
        </option>
        @endforeach
    </select>

    <label for="year" class="mr-2">Tahun:</label>
    <select name="year" id="year" class="form-control mr-4">
        @foreach(range(now()->year, now()->year - 5) as $y)
        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
            {{ $y }}
        </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Tampilkan</button>
    </form>

    <!-- Bar Chart Produk Terlaris -->
    <div class="card">
    <div class="card-header">
        <h3 class="card-title">5 Produk Terlaris ({{ DateTime::createFromFormat('!m', $month)->format('F') }} {{ $year }})</h3>
    </div>
    <div class="card-body">
        <canvas id="topProductsChart" height="100"></canvas>
    </div>
    </div>

    <!-- Bar Chart Stok Terbanyak -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Produk dengan Stok Terbanyak</h3>
        </div>
        <div class="card-body">
            <canvas id="stokChart" height="100"></canvas>
        </div>
    </div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('topProductsChart').getContext('2d');

    const labels = [
        @foreach($labels as $label)
            "{{ $label }}"@if(!$loop->last),@endif
        @endforeach
    ];

    const values = [
        @foreach($values as $v)
            {{ $v }}@if(!$loop->last),@endif
        @endforeach
    ];

    // Otomatis sesuaikan tinggi canvas dengan jumlah data
    const chartHeight = labels.length * 50;
    document.getElementById('topProductsChart').height = chartHeight;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Terjual (pcs)',
                data: values,
                backgroundColor: '#28a745',
                borderRadius: 5,
                barPercentage: 0.6,          // Lebar bar 60%
                categoryPercentage: 0.7       // Jarak antar bar
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Terjual'
                    },
                    grid: {
                        drawBorder: false,
                        color: '#e0e0e0'
                    }
                },
                y: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 14
                        }
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.x + ' pcs';
                        }
                    }
                }
            }
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const stokCtx = document.getElementById('stokChart').getContext('2d');

    const stokLabels = [
        @foreach($stokLabels as $label)
            "{{ $label }}"@if(!$loop->last),@endif
        @endforeach
    ];

    const stokValues = [
        @foreach($stokValues as $v)
            {{ $v }}@if(!$loop->last),@endif
        @endforeach
    ];

    // Atur tinggi chart stok
    const stokCanvas = document.getElementById('stokChart');
    stokCanvas.height = stokLabels.length * 50;

    new Chart(stokCtx, {
        type: 'bar',
        data: {
            labels: stokLabels,
            datasets: [{
                label: 'Jumlah Stok (pcs)',
                data: stokValues,
                backgroundColor: '#17a2b8', // Biru muda
                borderRadius: 5,
                barPercentage: 0.6,
                categoryPercentage: 0.7
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Stok'
                    },
                    grid: {
                        drawBorder: false,
                        color: '#e0e0e0'
                    }
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { size: 14 } }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.x + ' pcs';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush

