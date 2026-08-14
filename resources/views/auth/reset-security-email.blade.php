<x-guest-layout>
    <style>
        .glass-form input[type="email"] {
            background-color: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
            padding: 0.5rem 0.75rem !important;
            border-radius: 0.375rem !important;
        }

        .glass-form input::placeholder {
            color: rgba(255, 255, 255, 0.6) !important;
        }
    </style>

    <div class="max-w-md mx-auto mt-12 p-6 backdrop-blur-sm rounded-lg glass-form">
        <h2 class="text-2xl font-semibold text-white mb-4">
            Lupa Password via Pertanyaan Keamanan
        </h2>

        <form method="POST" action="{{ route('reset.security.email.send') }}">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-white" />
                <x-text-input
                    id="email"
                    type="email"
                    name="email"
                    class="block mt-1 w-full"
                    placeholder="Masukkan Email"
                    :value="old('email')"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <!-- Tombol Kembali -->
                <a href="{{ route('login') }}"
                   class="inline-flex items-center px-4 py-2 bg-white text-black text-sm font-medium rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300">
                    ← Kembali
                </a>

                <!-- Tombol Lanjutkan -->
                <x-primary-button>
                    {{ __('Lanjutkan') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
