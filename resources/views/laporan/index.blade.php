@extends('layouts.admin')

@section('title', 'Pilih Laporan')

@php
    function bulanIndonesia($monthNumber) {
        $bulan = [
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
            12 => 'Desember'
        ];
        return $bulan[$monthNumber] ?? '';
    }
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Pilih Jenis Laporan</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Laporan Pemesanan -->
                        <div class="col-md-6">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Laporan Pemesanan</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('laporan.pemesanan') }}" method="GET">
                                        <div class="form-group">
                                            <label>Pilih Periode</label>
                                            <select class="form-control" name="periode" id="periode-pemesanan">
                                                <option value="bulan">Bulanan</option>
                                                <option value="minggu">Mingguan</option>
                                            </select>
                                        </div>

                                        <div class="form-group" id="bulan-pemesanan">
                                            <label>Pilih Bulan</label>
                                            <select class="form-control" name="bulan">
                                                @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" {{ $i == date('m') ? 'selected' : '' }}>
                                                        {{ bulanIndonesia($i) }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="form-group" id="tahun-pemesanan">
                                            <label>Pilih Tahun</label>
                                            <select class="form-control" name="tahun">
                                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="form-group d-none" id="minggu-pemesanan">
                                            <label>Pilih Minggu</label>
                                            <select class="form-control" name="minggu">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">Minggu ke-{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Generate Laporan</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Pengeluaran -->
                        <div class="col-md-6">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Laporan Pengeluaran</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('laporan.pengeluaran') }}" method="GET">
                                        <div class="form-group">
                                            <label>Pilih Periode</label>
                                            <select class="form-control" name="periode" id="periode-pengeluaran">
                                                <option value="bulan">Bulanan</option>
                                                <option value="minggu">Mingguan</option>
                                            </select>
                                        </div>

                                        <div class="form-group" id="bulan-pengeluaran">
                                            <label>Pilih Bulan</label>
                                            <select class="form-control" name="bulan">
                                                @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" {{ $i == date('m') ? 'selected' : '' }}>
                                                        {{ bulanIndonesia($i) }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="form-group" id="tahun-pengeluaran">
                                            <label>Pilih Tahun</label>
                                            <select class="form-control" name="tahun">
                                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="form-group d-none" id="minggu-pengeluaran">
                                            <label>Pilih Minggu</label>
                                            <select class="form-control" name="minggu">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">Minggu ke-{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-success">Generate Laporan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle untuk laporan pemesanan
        $('#periode-pemesanan').change(function() {
            if($(this).val() === 'minggu') {
                $('#bulan-pemesanan, #tahun-pemesanan').removeClass('d-none');
                $('#minggu-pemesanan').removeClass('d-none');
            } else {
                $('#bulan-pemesanan, #tahun-pemesanan').removeClass('d-none');
                $('#minggu-pemesanan').addClass('d-none');
            }
        });

        // Toggle untuk laporan pengeluaran
        $('#periode-pengeluaran').change(function() {
            if($(this).val() === 'minggu') {
                $('#bulan-pengeluaran, #tahun-pengeluaran').removeClass('d-none');
                $('#minggu-pengeluaran').removeClass('d-none');
            } else {
                $('#bulan-pengeluaran, #tahun-pengeluaran').removeClass('d-none');
                $('#minggu-pengeluaran').addClass('d-none');
            }
        });
    });
</script>
@endsection
