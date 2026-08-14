@extends('layouts.print')

@section('content')
    <div class="receipt-container"
        style="width: 100%; max-width: 80mm; margin: 0 auto; font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.3;">
        <!-- Header Receipt -->
        <div class="receipt-header text-center mb-2">
            <h2 style="font-weight: bold; margin: 5px 0; font-size: 16px; text-transform: uppercase;">PORTAFIGHTER</h2>
            <p style="margin: 0; font-size: 11px;">Jl. Brawijaya No.13, Kerek, Margomulyo</p>
            <p style="margin: 0; font-size: 11px;">Kec. Ngawi, Kabupaten Ngawi</p>
            <p style="margin: 0; font-size: 11px;">Telp: 081334377615</p>
            <hr style="border-top: 1px dashed #000; margin: 8px 0;">
        </div>

        <!-- Order Info -->
        <div class="order-info mb-2" style="font-size: 11px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                <span style="font-weight: bold;">No. Pesanan:</span>
                <span>{{ $pesanan->nomor_pesanan }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                <span style="font-weight: bold;">Tanggal:</span>
                <span>{{ $pesanan->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                <span style="font-weight: bold;">Kasir:</span>
                <span>{{ $pesanan->nama_kasir ?? '-' }}</span>
            </div>
            <hr style="border-top: 1px dashed #000; margin: 8px 0;">
        </div>

        <!-- Order Items -->
        <div class="order-items mb-2">
            <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 2px 0; border-bottom: 1px dashed #000; width: 50%;">Item</th>
                        <th style="text-align: center; padding: 2px 0; border-bottom: 1px dashed #000; width: 15%;">Qty</th>
                        <th style="text-align: right; padding: 2px 0; border-bottom: 1px dashed #000; width: 35%;">Subtotal
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->details as $item)
                        <tr>
                            <td style="padding: 3px 0; vertical-align: top;">
                                {{ $item->nama_produk }}
                                <div style="font-size: 10px; color: #555;">@
                                    {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                            </td>
                            <td style="text-align: center; padding: 3px 0; vertical-align: top;">{{ $item->jumlah }}</td>
                            <td style="text-align: right; padding: 3px 0; vertical-align: top;">
                                {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <hr style="border-top: 1px dashed #000; margin: 8px 0;">
        </div>

        <!-- Order Summary -->
        <div class="order-summary" style="font-size: 12px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
            </div>
            @if ($pesanan->diskon > 0)
                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                    <span>Diskon ({{ $pesanan->diskon }}%):</span>
                    <span>- Rp {{ number_format(($pesanan->total_harga * $pesanan->diskon) / 100, 0, ',', '.') }}</span>
                </div>
            @endif
            <hr style="border-top: 1px dashed #000; margin: 8px 0;">
            <div
                style="display: flex; justify-content: space-between; font-weight: bold; font-size: 14px; margin-bottom: 8px;">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
            </div>

            <!-- Payment Information -->
            <hr style="border-top: 1px solid #000; margin: 8px 0;">
            <div style="text-align: center; font-weight: bold; margin-bottom: 6px; font-size: 13px;">
                PEMBAYARAN {{ strtoupper($pesanan->metode_pembayaran) }}
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                <span>Bayar:</span>
                <span>Rp {{ number_format($pesanan->nominal_bayar, 0, ',', '.') }}</span>
            </div>

            @if ($pesanan->metode_pembayaran === 'cash')
                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($pesanan->kembalian, 0, ',', '.') }}</span>
                </div>
            @else
                <div style="text-align: center; font-size: 11px; margin-top: 4px; font-style: italic;">
                    * Pembayaran QRIS telah lunas *
                </div>
            @endif
        </div>

        <!-- Footer Receipt -->
        <div class="receipt-footer text-center" style="margin-top: 15px; font-size: 10px;">
            <hr style="border-top: 1px dashed #000; margin: 8px 0;">
            <p style="margin: 5px 0;">Terima kasih atas kunjungan Anda</p>
            <p style="margin: 5px 0; font-style: italic;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
            <p style="margin: 5px 0;">=== Layanan Konsumen ===</p>
            <p style="margin: 5px 0;">Email: portafighter@gmail.com</p>
            <p style="margin: 5px 0; font-size: 9px;">{{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <style>
        @media print {
            .receipt-container {
                width: 80mm !important;
                /* Untuk printer 80mm */
                /* width: 58mm !important; /* Untuk printer 58mm */
                padding: 0;
                margin: 0;
                font-size: 12px;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .no-print,
            .no-print * {
                display: none !important;
            }

            @page {
                size: auto;
                margin: 0mm;
            }
        }

        /* For screen preview */
        @media screen {
            .receipt-container {
                border: 1px solid #ddd;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                padding: 15px;
                margin: 20px auto;
            }
        }

        .receipt-header,
        .receipt-footer {
            text-align: center;
            width: 100%;
        }
    </style>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
                // Close window after printing (may not work in all browsers)
                setTimeout(function() {
                    window.close();
                }, 300);
            }, 300);
        };
    </script>
@endsection
