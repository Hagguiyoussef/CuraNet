<x-guest-layout>
    <x-auth-card class="space-y-6">
        <div class="text-center">
            <x-application-logo class="mx-auto h-14 w-14" />
            <h1 class="mt-6 text-3xl font-semibold tracking-tight text-slate-900">Confirm your password</h1>
            <p class="mt-3 text-sm text-slate-500">This is a secure area. Please confirm your password before continuing.</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end">
                <x-primary-button class="w-full py-3 text-base">{{ __('Confirm') }}</x-primary-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
