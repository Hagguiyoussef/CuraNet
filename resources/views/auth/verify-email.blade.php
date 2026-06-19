<x-guest-layout>
    <x-auth-card class="space-y-6">
        <div class="text-center">
            <x-application-logo class="mx-auto h-14 w-14" />
            <h1 class="mt-6 text-3xl font-semibold tracking-tight text-slate-900">Verify your email</h1>
            <p class="mt-3 text-sm text-slate-500">We sent a verification link to your inbox. Click it to continue into your dashboard.</p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="rounded-3xl bg-emerald-100 p-4 text-sm text-emerald-700">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="space-y-4 sm:flex sm:items-center sm:justify-between sm:gap-4">
            <form method="POST" action="{{ route('verification.send') }}" class="sm:flex-1">
                @csrf
                <x-primary-button class="w-full py-3 text-base">{{ __('Resend verification email') }}</x-primary-button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="sm:flex-1">
                @csrf
                <button type="submit" class="inline-flex w-full justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('Log out') }}</button>
            </form>
        </div>
    </x-auth-card>
</x-guest-layout>
