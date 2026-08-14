@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Pesanan</h2>
            <a href="{{ route('pesanan.create') }}" class="btn btn-success">
                <i class="fas fa-plus mr-1"></i> Buat Pesanan
            </a>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('pesanan.index') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="form-label small text-muted mb-1">Bulan</label>
                                <select class="form-control form-control-sm" name="bulan">
                                    <option value="">-- Semua Bulan --</option>
                                    @foreach ([
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ] as $monthNum => $monthName)
                                        <option value="{{ $monthNum }}"
                                            {{ request('bulan') == $monthNum ? 'selected' : '' }}>
                                            {{ $monthName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="form-label small text-muted mb-1">Tahun</label>
                                <select class="form-control form-control-sm" name="tahun">
                                    <option value="">-- Semua Tahun --</option>
                                    @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="form-label small text-muted mb-1">Nama Kasir</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="kasir" class="form-control border-start-0"
                                        placeholder="Cari nama kasir..." value="{{ request('kasir') }}">
                                    <span class="input-group-text bg-transparent border-start-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mt-3">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary btn-sm flex-grow-1 me-3">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2 mt-3">
                            <div class="d-flex">
                                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary btn-sm flex-grow-1">
                                    <i class="fas fa-sync-alt me-1"></i> Reset
                                </a>
                            </div>
                        </div>
                        <!-- <div class="col-md-2 mt-3">
                            <div class="d-flex">
                                <a href="{{ route('laporan.pemesanan', [
                                    'bulan' => request('bulan'),
                                    'tahun' => request('tahun'),
                                    'kasir' => request('kasir'),
                                ]) }}"
                                    class="btn btn-secondary btn-sm flex-grow-1">
                                    <i class="nav-icon fas fa-file-alt mr-1"></i>Cetak Laporan
                                </a>
                            </div>
                        </div> -->
                    </div>
                </form>
            </div>
        </div>


        <div class="card">
            <div class="card-header text-black">
                <div class="row">
                    <div class="col-md-3"><strong>Nomor Pesanan</strong></div>
                    <div class="col-md-3"><strong>Nama Pemesan</strong></div>
                    <div class="col-md-2"><strong>Nama Kasir</strong></div>
                    <div class="col-md-2"><strong>Tanggal</strong></div>
                    <div class="col-md-2"><strong>Aksi</strong></div>
                </div>
            </div>

            <div class="card-body">
                @foreach ($pesanan as $order)
                    <div class="row align-items-center border-bottom py-2">
                        <div class="col-md-3">
                            <strong>{{ $order->nomor_pesanan }}</strong>
                        </div>
                        <div class="col-md-3">{{ $order->nama_pemesan }}</div>
                        <div class="col-md-2">{{ $order->nama_kasir ?? '-' }}</div>
                        <div class="col-md-2">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        <div class="col-md-2">
                            <button class="btn btn-sm btn-info detail-btn" data-id="{{ $order->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                           <form action="{{ route('pesanan.destroy', $order->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="{{ route('pesanan.struk', $order->id) }}"
                                    class="btn btn-sm btn-secondary print-btn" target="_blank"
                                    onclick="printStruk(event, this.href)">
                                    <i class="fas fa-print"></i>
                                </a>

                            </form>

                        </div>
                    </div>
                @endforeach
            </div>

        @if ($pesanan->total() > 10)
    <div class="mt-3 d-flex justify-content-between align-items-center">
        <div>
            Menampilkan {{ $pesanan->firstItem() }} - {{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} data
        </div>
        <div>
            {{ $pesanan->links('pagination::bootstrap-4') }}
        </div>  
    </div>
@endif


    <!-- Modal Detail Pesanan -->

    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="detailModalLabel">Detail Pesanan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Nomor Pesanan :</p>
                                <p style="flex-grow: 1;"> <span id="modal-nomor" class="text-primary ml-2"></span></p>
                            </div>
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Tanggal Pesanan :</p>
                                <p style="flex-grow: 1;"> <span id="modal-tanggal" class="ml-2"></span></p>
                            </div>
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Nama Pemesan :</p>
                                <p style="flex-grow: 1;"> <span id="modal-pemesan" class="ml-2"></span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Nama Kasir :</p>
                                <p style="flex-grow: 1;"> <span id="modal-nama_kasir" class="ml-2"></span></p>
                            </div>
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Total Harga :</p>
                                <p style="flex-grow: 1;"> <span id="modal-total" class="font-weight-bold ml-2"></span>
                                </p>
                            </div>
                            <div style="display: flex;">
                                <p style="min-width: 150px; text-align: right; font-weight: bold;">Diskon :</p>
                                <p style="flex-grow: 1;"> <span id="modal-diskon" class="text-danger ml-2"></span></p>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th width="15%">Harga Satuan</th>
                                    <th width="10%">Jumlah</th>
                                    <th width="15%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modal-items">
                                <!-- Items will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4 justify-content-end">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded shadow-sm">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <th class="text-right" style="width: 60%;">Metode Pembayaran:</th>
                                            <td class="text-right font-weight-bold" id="modal-summary-metode">-</td>
                                        </tr>
                                        <tr id="modal-summary-nominal-container">
                                            <th class="text-right" style="width: 60%;">Nominal Bayar:</th>
                                            <td class="text-right font-weight-bold text-black" id="modal-summary-nominal">
                                                Rp 0</td>
                                        </tr>
                                        <tr>
                                            <th class="text-right" style="width: 60%;">Total Harga:</th>
                                            <td class="text-right font-weight-bold" id="modal-summary-total">Rp 0</td>
                                        </tr>
                                        <tr>
                                            <th class="text-right" style="width: 60%;">Diskon:</th>
                                            <td class="text-right font-weight-bold text-danger" id="modal-summary-diskon">0%
                                                (Rp 0)</td>
                                        </tr>
                                        <tr>
                                            <th class="text-right" style="width: 60%;">Total Akhir:</th>
                                            <td class="text-right font-weight-bold text-success"
                                                id="modal-summary-total-akhir">Rp 0</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-center py-1">
                                                <span
                                                    style="border-bottom: 2px dashed #6c757d; width: 100%; display: inline-block;"></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-right" style="width: 60%;">Kembalian:</th>
                                            <td class="text-right font-weight-bold text-success"
                                                id="modal-summary-kembalian">Rp 0</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Fungsi format Rupiah
            function formatRupiah(angka) {
                return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
            }

            // Handle modal detail
            $(document).on('click', '.detail-btn', function() {
                const orderId = $(this).data('id');
                const modal = $('#detailModal');

                // Reset dan tampilkan loading
                modal.find('.modal-body span').text('');
                modal.find('#modal-items').html(
                    '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>'
                );
                modal.modal('show');

                // AJAX request
                $.ajax({
                    url: "/pesanan/" + orderId + "/detail",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;

                            // Hitung diskon dan total akhir
                            const diskonPercentage = data.diskon || 0;
                            const diskonAmount = (data.total_harga * diskonPercentage) / 100;
                            const totalAkhir = data.total_harga - diskonAmount;

                            // Isi data header
                            $('#modal-nomor').text(data.nomor_pesanan || '-');
                            $('#modal-pemesan').text(data.nama_pemesan || '-');
                            $('#modal-nama_kasir').text(data.nama_kasir || '-');
                            $('#modal-tanggal').text(data.tanggal || '-');
                            $('#modal-total').text(formatRupiah(data.total_harga || 0));
                            $('#modal-diskon').text(diskonPercentage + '% (' + formatRupiah(
                                diskonAmount) + ')');

                            // Isi data pembayaran
                            const metodePembayaran = data.metode_pembayaran || '-';
                            console.log(metodePembayaran);
                            $('#modal-metode-pembayaran').text(metodePembayaran.toUpperCase());

                            if (metodePembayaran === 'qris') {
                                $('#modal-nominal-bayar').text(formatRupiah(data
                                    .nominal_bayar || 0));
                                $('#modal-kembalian').text('Pembayaran QRIS');
                                $('#modal-kembalian-container').show();
                            } else if (metodePembayaran === 'cash') {
                                $('#modal-nominal-bayar').text(formatRupiah(data
                                    .nominal_bayar || 0));
                                $('#modal-kembalian').text(formatRupiah(data.kembalian || 0));
                                $('#modal-kembalian-container').show();
                            } else {
                                $('#modal-nominal-bayar').text('-');
                                $('#modal-kembalian-container').hide();
                            }

                            // Isi summary di footer
                            $('#modal-summary-total').text(formatRupiah(data.total_harga || 0));
                            $('#modal-summary-diskon').text(diskonPercentage + '% (' +
                                formatRupiah(diskonAmount) + ')');
                            $('#modal-summary-total-akhir').text(formatRupiah(totalAkhir));

                            // Summary pembayaran
                            $('#modal-summary-metode').text(metodePembayaran.toUpperCase());
                            if (metodePembayaran === 'qris') {
                                $('#modal-summary-nominal').text(formatRupiah(data
                                    .nominal_bayar || 0));
                                $('#modal-summary-kembalian').text('Pembayaran QRIS');
                                $('#modal-summary-nominal-container').show();
                                $('#modal-summary-kembalian-container').show();
                            } else if (metodePembayaran === 'cash') {
                                $('#modal-summary-nominal').text(formatRupiah(data
                                    .nominal_bayar || 0));
                                $('#modal-summary-kembalian').text(formatRupiah(data
                                    .kembalian || 0));
                                $('#modal-summary-nominal-container').show();
                                $('#modal-summary-kembalian-container').show();
                            } else {
                                $('#modal-summary-nominal-container').hide();
                                $('#modal-summary-kembalian-container').hide();
                            }

                            // Isi tabel items
                            const itemsBody = $('#modal-items');
                            itemsBody.empty();

                            if (data.details && data.details.length > 0) {
                                data.details.forEach((item, index) => {
                                    itemsBody.append(`
                                                        <tr>
                                                            <td>${index + 1}</td>
                                                            <td>${item.kode_produk || '-'}</td>
                                                            <td>${item.nama_produk || '-'}</td>
                                                            <td>${formatRupiah(item.harga_satuan || 0)}</td>
                                                            <td>${item.jumlah || 0}</td>
                                                            <td>${formatRupiah(item.subtotal || 0)}</td>
                                                        </tr>
                                                    `);
                                });
                            } else {
                                itemsBody.html(
                                    '<tr><td colspan="6" class="text-center">Tidak ada item pesanan</td></tr>'
                                );
                            }
                        } else {
                            $('#modal-items').html(
                                '<tr><td colspan="6" class="text-center text-danger">' +
                                (response.message || 'Data tidak ditemukan') +
                                '</td></tr>'
                            );
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Gagal memuat data';
                        if (xhr.status === 404) {
                            errorMsg = 'Data tidak ditemukan (404)';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }

                        $('#modal-items').html(
                            '<tr><td colspan="6" class="text-center text-danger">' +
                            errorMsg +
                            '</td></tr>'
                        );
                    }
                });
            });

            function printStruk(event, url) {
                event.preventDefault();
                const printWindow = window.open(url, '_blank', 'width=400,height=600');

                const printInterval = setInterval(() => {
                    if (printWindow.document.readyState === 'complete') {
                        clearInterval(printInterval);
                        printWindow.print();
                    }
                }, 100);
            }
        });
    </script>
@endpush
