<x-guest-layout>
    <div class="cn-card">

        <h2 class="cn-card-title">Welcome back</h2>
        <p class="cn-card-sub">Sign in to access your clinic dashboard.</p>

        @if (session('status'))
            <div class="cn-alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login', absolute: false) }}">
            @csrf

            <div class="cn-field">
                <label class="cn-label" for="email">Email address</label>
                <input
                    id="email"
                    class="cn-input {{ $errors->has('email') ? 'error' : '' }}"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="doctor@clinic.com"
                    required
                    autofocus
                    autocomplete="username"
                />
                @error('email')
                    <div class="cn-error-msg">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><circle cx="6" cy="6" r="5.5" stroke="currentColor"/><path d="M6 3.5V6.5M6 8.5V8.51" stroke="currentColor" stroke-linecap="round"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="cn-field">
                <label class="cn-label" for="password">Password</label>
                <input
                    id="password"
                    class="cn-input {{ $errors->has('password') ? 'error' : '' }}"
                    type="password"
                    name="password"
                    placeholder="••••••••••"
                    required
                    autocomplete="current-password"
                />
                @error('password')
                    <div class="cn-error-msg">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><circle cx="6" cy="6" r="5.5" stroke="currentColor"/><path d="M6 3.5V6.5M6 8.5V8.51" stroke="currentColor" stroke-linecap="round"/></svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="cn-check-row">
                <label class="cn-check-label">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="cn-forgot" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="cn-btn-primary">Sign in</button>

        </form>
    </div>
</x-guest-layout>
