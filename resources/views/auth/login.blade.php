<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-brand dark:text-[#EDEDEC]">{{ __('Log in') }}</h1>
        <p class="mt-1 text-sm text-brand-muted dark:text-[#A1A09A]">
            {{ __('Log in en tu cuenta para continuar.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-[#e3e3e0] dark:border-[#3E3E3A] text-brand-accent shadow-sm focus:ring-brand-accent" name="remember">
                <span class="ms-2 text-sm text-brand-muted dark:text-[#A1A09A]">{{ __('Recordarme') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-brand-muted dark:text-[#A1A09A] hover:text-brand dark:hover:text-[#EDEDEC] underline" href="{{ route('password.request') }}">
                    {{ __('Olvidaste tu contraseña?') }}
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-brand-muted dark:text-[#A1A09A]">
            {{ __('Necesitas una cuenta?') }}
            <a href="{{ route('register') }}" class="font-medium text-brand-accent hover:underline">
                {{ __('Registrate') }}
            </a>
        </p>
    @endif
</x-guest-layout>
