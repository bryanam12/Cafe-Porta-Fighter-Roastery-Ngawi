@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-user-edit"></i> Edit Pengguna
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama & Email --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Masukkan alamat email"
                                   required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Password Baru (Opsional) --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password">Password Baru (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                    </div>
                </div>

                {{-- Role & Pertanyaan Keamanan --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="role">Role Pengguna</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-user-tag"></i>
                            </span>
                            <select id="role"
                                    name="role"
                                    class="form-select @error('role') is-invalid @enderror"
                                    required>
                                <option value="admin" {{ old('role', $user->role)=='admin'?'selected':'' }}>
                                    Admin
                                </option>
                                <option value="kasir" {{ old('role', $user->role)=='kasir'?'selected':'' }}>
                                    Kasir
                                </option>
                            </select>
                        </div>
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="security_question">Pertanyaan Keamanan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-question-circle"></i>
                            </span>
                            <select id="security_question"
                                    name="security_question"
                                    class="form-select @error('security_question') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Pertanyaan --</option>
                                <option value="Ibu kandung Anda siapa?"
                                    {{ old('security_question', $user->security_question)=='Ibu kandung Anda siapa?'?'selected':'' }}>
                                    Ibu kandung Anda siapa?
                                </option>
                                <option value="Nama hewan peliharaan pertama Anda?"
                                    {{ old('security_question', $user->security_question)=='Nama hewan peliharaan pertama Anda?'?'selected':'' }}>
                                    Nama hewan peliharaan pertama Anda?
                                </option>
                                <option value="Sekolah dasar Anda di mana?"
                                    {{ old('security_question', $user->security_question)=='Sekolah dasar Anda di mana?'?'selected':'' }}>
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
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="security_answer">Jawaban Keamanan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="text"
                                   id="security_answer"
                                   name="security_answer"
                                   class="form-control @error('security_answer') is-invalid @enderror"
                                   placeholder="Masukkan jawaban"
                                   required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('security_answer')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function() {
        $('.toggle-password').click(function() {
            const input = $(this).siblings('input');
            const icon  = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type','text');
                icon.toggleClass('fa-eye fa-eye-slash');
            } else {
                input.attr('type','password');
                icon.toggleClass('fa-eye-slash fa-eye');
            }
        });
    });
</script>
@endsection