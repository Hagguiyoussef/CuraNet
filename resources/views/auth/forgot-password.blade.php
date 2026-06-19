<x-guest-layout>
    <x-auth-card class="space-y-6">
        <div class="space-y-4 text-center">
            <div class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">
                Password help
            </div>

            <div>
                <x-application-logo class="mx-auto h-14 w-14" />
                <h1 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900">
                    Reset your password
                </h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Enter the email connected to your clinic account and we will send a secure reset link.
                </p>
            </div>
        </div>

        <x-auth-session-status class="rounded-3xl bg-slate-100 p-4 text-sm text-slate-700" :status="session('status')" />

        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
            <p class="font-medium text-slate-800">What happens next</p>
            <ul class="mt-2 space-y-1 leading-6">
                <li>1. We email you a reset link.</li>
                <li>2. Open the link from your inbox.</li>
                <li>3. Choose a new password and sign in again.</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex flex-col gap-3">
                <x-primary-button class="w-full py-3 text-base">
                    {{ __('Send reset link') }}
                </x-primary-button>

                <a href="{{ route('login') }}" class="inline-flex justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Back to login
                </a>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
