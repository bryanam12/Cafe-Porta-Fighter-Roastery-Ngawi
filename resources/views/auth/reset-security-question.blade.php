<x-guest-layout>
    <style>
        .glass-form input[type="text"],
        .glass-form input[type="password"] {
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
            Jawab Pertanyaan Keamanan
        </h2>

        <form method="POST" action="{{ route('reset.security.question.post', $user) }}">
            @csrf

            <p class="text-white mb-4">
                <strong>{{ $user->security_question }}</strong>
            </p>

            <div class="mb-4">
                <x-input-label for="security_answer" :value="__('Jawaban Keamanan')" class="text-white" />
                <x-text-input
                    id="security_answer"
                    type="text"
                    name="security_answer"
                    class="block mt-1 w-full"
                    placeholder="Masukkan Jawaban"
                    required
                />
                <x-input-error :messages="$errors->get('security_answer')" class="mt-2 text-red-300" />
            </div>

            <div class="mb-4">
                <x-input-label for="password" :value="__('Password Baru')" class="text-white" />
                <x-text-input
                    id="password"
                    type="password"
                    name="password"
                    class="block mt-1 w-full"
                    placeholder="Password Baru"
                    required
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
            </div>

            <div class="mb-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-white" />
                <x-text-input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="block mt-1 w-full"
                    placeholder="Konfirmasi Password"
                    required
                />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Reset Password') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>