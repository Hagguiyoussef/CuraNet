<x-guest-layout>
    <x-auth-card class="space-y-6">
        <div class="text-center">
            <x-application-logo class="mx-auto h-14 w-14" />
            <h1 class="mt-6 text-3xl font-semibold tracking-tight text-slate-900">Choose a new password</h1>
            <p class="mt-3 text-sm text-slate-500">Secure your account by updating your password with a strong, memorable phrase.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-2 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex justify-end">
                <x-primary-button class="w-full py-3 text-base">{{ __('Reset Password') }}</x-primary-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
