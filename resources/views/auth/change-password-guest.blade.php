<x-guest-layout>
    <style>
        .glass-form input {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: .5rem .75rem;
            border-radius: .375rem;
            width: 100%;
            margin-bottom: 1rem;
        }
        .glass-form button,
        .glass-form .back-button {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: .5rem 1rem;
            border: none;
            border-radius: .375rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .glass-form button:hover,
        .glass-form .back-button:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>

    <div class="max-w-md mx-auto mt-12 p-6 backdrop-blur-sm rounded-lg glass-form">
        <h2 class="text-2xl font-semibold text-white mb-4">Ubah Password</h2>

        @if(session('status'))
            <div class="text-green-400 mb-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.change.store') }}">
            @csrf

            <input
                type="email"
                name="email"
                placeholder="Email"
                value="{{ old('email') }}"
                required
                autofocus
            >
            <x-input-error :messages="$errors->get('email')" class="text-red-400 mb-2" />

            <input
                type="password"
                name="current_password"
                placeholder="Password Lama"
                required
            >
            <x-input-error :messages="$errors->get('current_password')" class="text-red-400 mb-2" />

            <input
                type="password"
                name="password"
                placeholder="Password Baru"
                required
            >
            <x-input-error :messages="$errors->get('password')" class="text-red-400 mb-2" />

            <input
                type="password"
                name="password_confirmation"
                placeholder="Konfirmasi Password"
                required
            >
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-red-400 mb-2" />

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('login') }}" class="back-button">← Kembali</a>
                <button type="submit">Simpan Password Baru</button>
            </div>
        </form>
    </div>
</x-guest-layout>
