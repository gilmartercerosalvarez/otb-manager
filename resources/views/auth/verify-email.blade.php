<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-brand dark:text-[#EDEDEC]">{{ __('Verify your email') }}</h1>
        <p class="text-sm text-brand-muted dark:text-[#A1A09A]">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full sm:w-auto underline text-sm text-brand-muted dark:text-[#A1A09A] hover:text-brand dark:hover:text-[#EDEDEC] rounded-sm focus:outline-none focus:ring-2 focus:ring-brand-accent focus:ring-offset-2 dark:focus:ring-offset-[#161615]">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
