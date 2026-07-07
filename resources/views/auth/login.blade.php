<x-layouts.app title="{{ __('ui.login') }} - Presto">
    <section class="auth-panel">
        <h1>{{ __('ui.login') }}</h1>

        <form method="POST" action="{{ route('login') }}" class="form">
            @csrf

            <label>
                {{ __('ui.email') }}
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label>
                {{ __('ui.password') }}
                <input type="password" name="password" required>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </label>

            <button type="submit" class="primary-button">{{ __('ui.enter') }}</button>
        </form>
    </section>
</x-layouts.app>
