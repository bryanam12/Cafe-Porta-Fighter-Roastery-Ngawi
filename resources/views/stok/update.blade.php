@extends('layouts.admin')

@section('title', 'Edit Stok')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mt-3">
                <div class="card-header text-black">
                    <h3 class="card-title font-weight-bold">Edit Stok</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('stok.update', $stok->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Barang</label>
                                <input type="text" name="kodeBarang" class="form-control" value="{{ $stok->kodeBarang }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="namaBarang" class="form-control" value="{{ $stok->namaBarang }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Stok</label>
                                <input type="number" name="jumlah" class="form-control" value="{{ $stok->jumlah }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stok Minimum</label>
                                <input type="number" name="stok_minimum" class="form-control" value="{{ $stok->stok_minimum }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" value="{{ $stok->satuan }}" required>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label small text-muted mb-1">Supplier</label>
                                    <select class="form-control form-control-sm @error('kodeSupplier') is-invalid @enderror"
                                            name="kodeSupplier" id="supplierFilter">
                                        <option value="">-- Semua Supplier --</option>
                                        @foreach($supplierList as $supplier)
                                            <option value="{{ $supplier->kodeSupplier }}"
                                                {{ $stok->kodeSupplier == $supplier->kodeSupplier ? 'selected' : '' }}
                                                data-supplier-info="{{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}">
                                                {{ $supplier->kodeSupplier }} - {{ $supplier->namaSupplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kodeSupplier')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-warning mr-2">
                                    <i class="fas fa-save me-1"></i> Perbarui
                                </button>
                                <a href="{{ route('stok.index') }}" class="btn btn-secondary ms-2">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    /* Style untuk select supplier */
    #supplierFilter {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        height: calc(1.8125rem + 2px);
        font-size: 0.875rem;
    }

    #supplierFilter:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Style untuk option */
    #supplierFilter option {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    /* Style untuk label */
    .form-label.small.text-muted {
        font-size: 0.75rem;
        color: #6c757d !important;
        margin-bottom: 0.25rem;
    }

    /* Style untuk error message */
    .invalid-feedback.small {
        font-size: 0.75rem;
    }

    /* Hover effect untuk option */
    #supplierFilter option:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const supplierSelect = document.getElementById('supplierFilter');

    if (supplierSelect) {
        // Tooltip untuk menampilkan info supplier saat hover
        supplierSelect.addEventListener('mouseover', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption) {
                this.title = selectedOption.dataset.supplierInfo || '';
            }
        });

        // Validasi real-time
        supplierSelect.addEventListener('change', function() {
            if (this.value && this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
            }
        });
    }
});
</script>
@endsection
