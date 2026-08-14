<x-guest-layout>
    <style>
        .glass-form input[type="email"],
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

    <div class="backdrop-blur-sm p-6 rounded-lg glass-form">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-white" />
                <x-text-input id="email" type="email" name="email" class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="text-white" />
                <x-text-input id="password" type="password" name="password" class="block mt-1 w-full" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
            </div>

            <!-- Lupa Password -->
            <div class="mt-2 text-right">
                <a href="{{ route('password.change') }}" class="text-sm text-white hover:underline mr-3">
                    {{ __('Ubah Password') }}
                </a>
                <a href="{{ route('reset.security.email') }}" class="text-sm text-white hover:underline">
                     Lupa Password
                </a>
            </div>

            <div class="flex items-center justify-end mt-4">
                <button type="submit" class="bg-white/20 hover:bg-white/30 text-white border border-white/30 hover:border-white/50 backdrop-blur-sm px-4 py-2 rounded-md">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
