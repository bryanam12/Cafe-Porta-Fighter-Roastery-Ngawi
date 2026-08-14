@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-user-plus"></i> Tambah Pengguna Baru
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- Nama --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap"
                                       required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="email">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="Masukkan alamat email"
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- Password --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="password">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Minimal 8 karakter"
                                       required>
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Ulangi password"
                                       required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- Role --}}
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="role">Role Pengguna</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-user-tag"></i>
                                </span>
                                <select class="form-select @error('role') is-invalid @enderror"
                                        id="role" name="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="admin" {{ old('role')=='admin' ? 'selected':'' }}>
                                        Admin
                                    </option>
                                    <option value="kasir" {{ old('role')=='kasir' ? 'selected':'' }}>
                                        Kasir
                                    </option>
                                </select>
                            </div>
                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Pertanyaan Keamanan --}}
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="security_question">Pertanyaan Keamanan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-question-circle"></i>
                                </span>
                                <select class="form-select @error('security_question') is-invalid @enderror"
                                        id="security_question" name="security_question" required>
                                    <option value="">Pilih Pertanyaan</option>
                                    <option value="ibu kandung Anda siapa?"
                                        {{ old('security_question')=='ibu kandung Anda siapa?'?'selected':'' }}>
                                        Ibu kandung Anda siapa?
                                    </option>
                                    <option value="nama hewan peliharaan pertama Anda?"
                                        {{ old('security_question')=='nama hewan peliharaan pertama Anda?'?'selected':'' }}>
                                        Nama hewan peliharaan pertama Anda?
                                    </option>
                                    <option value="sekolah dasar Anda di mana?"
                                        {{ old('security_question')=='sekolah dasar Anda di mana?'?'selected':'' }}>
                                        Sekolah dasar Anda di mana?
                                    </option>
                                </select>
                            </div>
                            @error('security_question')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Jawaban Keamanan --}}
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="security_answer">Jawaban Keamanan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('security_answer') is-invalid @enderror"
                                       id="security_answer"
                                       name="security_answer"
                                       placeholder="Masukkan jawaban"
                                       required>
                                <button class="btn btn-outline-secondary toggle-answer" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('security_answer')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // toggle password & security answer visibility
    $(function() {
        $('.toggle-password').click(function() {
            let inp = $(this).siblings('input');
            let ic  = $(this).find('i');
            if (inp.attr('type') === 'password') {
                inp.attr('type','text');
                ic.toggleClass('fa-eye fa-eye-slash');
            } else {
                inp.attr('type','password');
                ic.toggleClass('fa-eye-slash fa-eye');
            }
        });
        $('.toggle-answer').click(function() {
            let inp = $(this).siblings('input');
            let ic  = $(this).find('i');
            if (inp.attr('type') === 'text') {
                inp.attr('type','password');
                ic.toggleClass('fa-eye-slash fa-eye');
            } else {
                inp.attr('type','text');
                ic.toggleClass('fa-eye fa-eye-slash');
            }
        });
    });
</script>
@endsection