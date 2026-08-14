@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Buat Pesanan Baru</h2>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom-0 py-3">
                            <h5 class="mb-0 text-primary">
                                <i class="fas fa-user-circle mr-2"></i>Informasi Pemesan
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_pemesan" class="font-weight-bold">Nama Pemesan</label>
                                        <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan"
                                            required placeholder="Masukkan nama pemesan">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_kasir" class="font-weight-bold">Nama Kasir</label>
                                        <input type="text" class="form-control" id="nama_kasir" name="nama_kasir"
                                            placeholder="Masukkan nama kasir">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom-0 py-3">
                            <h5 class="mb-0 text-primary">
                                <i class="fas fa-utensils mr-2"></i>Menu Tersedia
                            </h5>
                        </div>
                        <div class="card-body p-3">
                            <form id="filter-menu-form">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-10">
                                        <div class="form-group mb-0">
                                            <label class="form-label small text-muted mb-1">Cari Menu</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="nama-produk-filter"
                                                    class="form-control border-start-0" placeholder="Ketik nama menu...">
                                                <span class="input-group-text bg-transparent border-start-0">
                                                    <i class="fas fa-search text-muted"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" id="reset-filter"
                                            class="btn btn-outline-secondary btn-sm w-100">
                                            <i class="fas fa-sync-alt me-1"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="card-body pt-0" style="max-height: 400px; overflow-y: auto;">
                            <div class="row" id="menu-container">
                                @foreach ($produk as $item)
                                    <div class="col-md-6 col-lg-4 mb-3 menu-item"
                                        data-name="{{ strtolower($item->namaProduk) }}">
                                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title font-weight-bold">{{ $item->namaProduk }}</h6>
                                                <p class="text-success font-weight-bold mb-2 mt-auto">
                                                    {{ $item->harga_formatted }}</p>
                                                <button type="button" class="btn btn-sm btn-outline-primary add-item w-100"
                                                    data-id="{{ $item->id }}" data-nama="{{ $item->namaProduk }}"
                                                    data-harga="{{ $item->harga }}">
                                                    <i class="fas fa-plus mr-1"></i> Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div id="no-results" class="text-center py-4" style="display: none;">
                                <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Tidak ada menu yang cocok dengan pencarian</p>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom-0 py-3">
                            <h5 class="mb-0 text-primary">
                                <i class="fas fa-shopping-cart mr-2"></i>Detail Pesanan
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table class="table" id="order-items">
                                    <thead>
                                        <tr>
                                            <th style="width: 40%">Item</th>
                                            <th style="width: 20%" class="text-right pr-3">Harga</th>
                                            <th style="width: 25%" class="text-center">Jumlah</th>
                                            <th style="width: 15%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Items will be added here by JavaScript -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="bg-light p-3 rounded mt-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="diskon" class="font-weight-bold">Diskon (%)</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="diskon" name="diskon"
                                                    min="0" max="100" value="0"
                                                    placeholder="Masukkan diskon">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="font-weight-bold">Total:</span>
                                                <span class="font-weight-bold" id="total-harga">Rp 0</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="font-weight-bold">Diskon:</span>
                                                <span class="font-weight-bold text-danger" id="display-diskon">Rp 0</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="font-weight-bold">Total Akhir:</span>
                                                <span class="font-weight-bold text-success" id="total-akhir">Rp 0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Bagian Pembayaran -->
                    <div class="bg-white border p-3 rounded mt-3">
                        <h6 class="font-weight-bold text-primary mb-3">
                            <i class="fas fa-credit-card mr-2"></i>Metode Pembayaran
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="metode_pembayaran" class="font-weight-bold">Metode Pembayaran
                                        <span class="text-danger">*</span></label>
                                    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran"
                                        required>
                                        <option value="cash" selected>Cash</option>
                                        <option value="qris">QRIS</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" id="nominal-bayar-container">
                                <div class="form-group">
                                    <label for="nominal_bayar" class="font-weight-bold">Nominal Bayar <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="nominal_bayar" name="nominal_bayar"
                                        min="0" step="0.01" placeholder="Masukkan nominal bayar" required>
                                </div>
                            </div>
                            <div class="col-md-4" id="kembalian-container">
                                <div class="form-group">
                                    <label class="font-weight-bold">Kembalian</label>
                                    <div class="form-control-plaintext font-weight-bold text-success"
                                        id="display-kembalian">Rp 0</div>
                                    <input type="hidden" id="kembalian" name="kembalian" value="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary btn-lg py-2 w-100">
                                <i class="fas fa-check-circle mr-2"></i>Buat Pesanan
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-outline-secondary btn-lg py-2 w-100" id="reset-form">
                                <i class="fas fa-redo mr-2"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .menu-item {
            transition: all 0.3s ease;
        }

        .menu-item.hide {
            display: none;
        }

        /* Style untuk tabel detail pesanan */
        #order-items {
            font-size: 0.9rem;
        }

        #order-items th {
            white-space: nowrap;
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }

        #order-items td {
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .quantity-control {
            width: 30px;
            height: 30px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-input {
            width: 45px;
            text-align: center;
            padding: 0.25rem;
            margin: 0 3px;
        }

        /* Scrollbar untuk menu tersedia */
        .card-body::-webkit-scrollbar {
            width: 8px;
        }

        .card-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .card-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .card-body::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .quantity-input {
                width: 40px;
            }

            #order-items {
                font-size: 0.85rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            let items = [];
            let total = 0;

            // Format currency
            function formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            // Refresh cart display
            function refreshCart() {
                const tbody = $('#order-items tbody');
                tbody.empty();
                total = 0;

                items.forEach(item => {
                    total += item.subtotal;

                    // Ganti bagian row template dalam fungsi refreshCart() dengan:
                    const row = `
                <tr>
                    <td class="align-middle">
                        <div class="font-weight-bold text-nowrap">${item.nama_produk}</div>
                    </td>
                    <td class="text-right align-middle pr-3">
                        <div class="text-nowrap">${formatRupiah(item.harga_satuan)}</div>
                    </td>
                    <td class="align-middle">
                        <div class="d-flex justify-content-center align-items-center">
                            <button class="btn btn-sm quantity-control btn-outline-secondary minus-item"
                                    data-id="${item.produk_id}">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" min="1" value="${item.jumlah}"
                                class="form-control form-control-sm quantity-input mx-1 item-quantity"
                                data-id="${item.produk_id}">
                            <button class="btn btn-sm quantity-control btn-outline-secondary plus-item"
                                    data-id="${item.produk_id}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </td>
                    <td class="align-middle text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item"
                                data-id="${item.produk_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
                    tbody.append(row);
                });

                const diskonPercentage = parseFloat($('#diskon').val()) || 0;
                const diskonAmount = (total * diskonPercentage) / 100;
                const totalAkhir = total - diskonAmount;

                $('#total-harga').text(formatRupiah(total));
                $('#display-diskon').text(`${diskonPercentage}% (${formatRupiah(diskonAmount)})`);
                $('#total-akhir').text(formatRupiah(totalAkhir));

                updateHiddenInputs();
            }


            // Handle metode pembayaran change
            $('#metode_pembayaran').on('change', function() {
                const metode = $(this).val();
                const totalAkhir = getTotalAkhir();

                if (metode === 'qris') {
                    // Untuk QRIS, nominal bayar otomatis sama dengan total akhir
                    $('#nominal_bayar').val(totalAkhir);
                    $('#nominal_bayar').prop('readonly', true);
                    $('#nominal-bayar-container label').html('Nominal Bayar');
                    $('#kembalian-container').hide();
                    updateKembalian();
                } else {
                    // Untuk Cash, user bisa input manual
                    $('#nominal_bayar').val('');
                    $('#nominal_bayar').prop('readonly', false);
                    $('#nominal-bayar-container label').html(
                        'Nominal Bayar <span class="text-danger">*</span>');
                    $('#kembalian-container').show();
                    updateKembalian();
                }
            });

            // Handle nominal bayar change
            $('#nominal_bayar').on('keyup change', function() {
                updateKembalian();
            });

            // Function to get total akhir
            function getTotalAkhir() {
                const diskonPercentage = parseFloat($('#diskon').val()) || 0;
                const diskonAmount = (total * diskonPercentage) / 100;
                return total - diskonAmount;
            }

            // Function to update kembalian
            function updateKembalian() {
                const metode = $('#metode_pembayaran').val();
                const nominalBayar = parseFloat($('#nominal_bayar').val()) || 0;
                const totalAkhir = getTotalAkhir();
                let kembalianValue = 0;

                if (metode === 'cash') {
                    kembalianValue = Math.max(0, nominalBayar - totalAkhir);
                    $('#display-kembalian').text(formatRupiah(kembalianValue));

                    // Validasi jika nominal bayar kurang dari total
                    if (nominalBayar > 0 && nominalBayar < totalAkhir) {
                        $('#display-kembalian').text('Nominal kurang!').removeClass('text-success').addClass(
                            'text-danger');
                        kembalianValue = 0;
                    } else {
                        $('#display-kembalian').removeClass('text-danger').addClass('text-success');
                    }
                } else {
                    $('#display-kembalian').text('Pembayaran QRIS');
                    kembalianValue = 0;
                }

                // Update hidden input untuk kembalian
                $('#kembalian').val(kembalianValue);
            }

            // Update refreshCart function to handle payment
            function refreshCart() {
                const tbody = $('#order-items tbody');
                tbody.empty();
                total = 0;

                items.forEach(item => {
                    total += item.subtotal;

                    const row = `
                    <tr>
                        <td class="align-middle">
                            <div class="font-weight-bold text-nowrap">${item.nama_produk}</div>
                        </td>
                        <td class="text-right align-middle pr-3">
                            <div class="text-nowrap">${formatRupiah(item.harga_satuan)}</div>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex justify-content-center align-items-center">
                                <button class="btn btn-sm quantity-control btn-outline-secondary minus-item"
                                        data-id="${item.produk_id}">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" min="1" value="${item.jumlah}"
                                    class="form-control form-control-sm quantity-input mx-1 item-quantity"
                                    data-id="${item.produk_id}">
                                <button class="btn btn-sm quantity-control btn-outline-secondary plus-item"
                                        data-id="${item.produk_id}">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </td>
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-item"
                                    data-id="${item.produk_id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                    tbody.append(row);
                });

                const diskonPercentage = parseFloat($('#diskon').val()) || 0;
                const diskonAmount = (total * diskonPercentage) / 100;
                const totalAkhir = total - diskonAmount;

                $('#total-harga').text(formatRupiah(total));
                $('#display-diskon').text(`${diskonPercentage}% (${formatRupiah(diskonAmount)})`);
                $('#total-akhir').text(formatRupiah(totalAkhir));

                // Update payment fields if QRIS
                const metode = $('#metode_pembayaran').val();
                if (metode === 'qris') {
                    $('#nominal_bayar').val(totalAkhir);
                }
                updateKembalian();
                updateHiddenInputs();
            }

            $('#diskon').on('change keyup', function() {
                let value = parseFloat($(this).val()) || 0;
                if (value > 100) {
                    value = 100;
                    $(this).val(100);
                } else if (value < 0) {
                    value = 0;
                    $(this).val(0);
                }
                refreshCart();
            });

            // Reset form
            $('#reset-form').click(function() {
                items = [];
                $('#diskon').val(0);
                $('#metode_pembayaran').val('cash').trigger('change');
                $('#nominal_bayar').val('');
                refreshCart();
                $('#nama_pemesan').val('');
                $('#nama_kasir').val('');
            });

            // Form validation before submit
            $('form').on('submit', function(e) {
                const metode = $('#metode_pembayaran').val();
                const nominalBayar = parseFloat($('#nominal_bayar').val()) || 0;
                const totalAkhir = getTotalAkhir();

                if (items.length === 0) {
                    e.preventDefault();
                    alert('Harap tambahkan minimal satu item ke pesanan!');
                    return false;
                }

                if (metode === 'cash' && nominalBayar < totalAkhir) {
                    e.preventDefault();
                    alert('Nominal bayar tidak boleh kurang dari total akhir!');
                    return false;
                }
            });
            // ...existing code...

            $('#diskon').on('change keyup', function() {
                let value = parseFloat($(this).val()) || 0;
                if (value > 100) {
                    value = 100;
                    $(this).val(100);
                } else if (value < 0) {
                    value = 0;
                    $(this).val(0);
                }
                refreshCart();
            });



            // Update hidden inputs for form submission
            function updateHiddenInputs() {
                $('input[name="items"]').remove();

                items.forEach((item, index) => {
                    $('form').append(`
                <input type="hidden" name="items[${index}][produk_id]" value="${item.produk_id}">
                <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">
            `);
                });
            }

            // Handle diskon change
            $('#diskon').on('change keyup', function() {
                refreshCart();
            });

            // Reset form
            $('#reset-form').click(function() {
                items = [];
                $('#diskon').val(0);
                refreshCart();
                $('#nama_pemesan').val('');
                $('#nama_kasir').val('');
            });


            // Add item to cart
            $(document).on('click', '.add-item', function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                const harga = parseFloat($(this).data('harga'));

                const existingItem = items.find(item => item.produk_id === id);

                if (existingItem) {
                    existingItem.jumlah += 1;
                    existingItem.subtotal = existingItem.harga_satuan * existingItem.jumlah;
                } else {
                    items.push({
                        produk_id: id,
                        nama_produk: nama,
                        harga_satuan: harga,
                        jumlah: 1,
                        subtotal: harga
                    });
                }

                refreshCart();

                // Add visual feedback
                $(this).html('<i class="fas fa-check mr-1"></i> Ditambahkan');
                $(this).removeClass('btn-outline-primary').addClass('btn-success');
                setTimeout(() => {
                    $(this).html('<i class="fas fa-plus mr-1"></i> Tambah');
                    $(this).removeClass('btn-success').addClass('btn-outline-primary');
                }, 1000);
            });

            // Remove item from cart
            $(document).on('click', '.remove-item', function() {
                const id = $(this).data('id');
                items = items.filter(item => item.produk_id !== id);
                refreshCart();
            });

            // Update quantity
            $(document).on('change', '.item-quantity', function() {
                const id = $(this).data('id');
                const jumlah = parseInt($(this).val()) || 1;

                const item = items.find(item => item.produk_id === id);
                if (item) {
                    item.jumlah = jumlah;
                    item.subtotal = item.harga_satuan * jumlah;
                }

                refreshCart();
            });

            // Plus button
            $(document).on('click', '.plus-item', function() {
                const id = $(this).data('id');
                const item = items.find(item => item.produk_id === id);
                if (item) {
                    item.jumlah += 1;
                    item.subtotal = item.harga_satuan * item.jumlah;
                }
                refreshCart();
            });

            // Minus button
            $(document).on('click', '.minus-item', function() {
                const id = $(this).data('id');
                const item = items.find(item => item.produk_id === id);
                if (item && item.jumlah > 1) {
                    item.jumlah -= 1;
                    item.subtotal = item.harga_satuan * item.jumlah;
                }
                refreshCart();
            });

            // Replace the existing filterMenu function with this:
            function filterMenu() {
                const searchTerm = $('#nama-produk-filter').val().toLowerCase();
                const kategoriFilter = $('#kategori-filter').val();
                let hasResults = false;

                $('.menu-item').each(function() {
                    const itemName = $(this).data('name');
                    const itemKategori = $(this).data('kategori');

                    const nameMatch = itemName.includes(searchTerm);
                    const kategoriMatch = !kategoriFilter || itemKategori === kategoriFilter;

                    const isMatch = nameMatch && kategoriMatch;

                    $(this).toggle(isMatch);
                    if (isMatch) hasResults = true;
                });

                // Tampilkan pesan jika tidak ada hasil
                $('#no-results').toggle(!hasResults);
                $('#menu-container').css('min-height', hasResults ? 'auto' : '200px');
            }

            // Event handlers for filtering
            $('#nama-produk-filter, #kategori-filter').on('keyup change', filterMenu);

            // Reset filter
            $('#reset-filter').click(function() {
                $('#nama-produk-filter').val('');
                $('#kategori-filter').val('');
                filterMenu();
            });
        });
    </script>
@endpush
