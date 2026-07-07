<x-layouts.app title="{{ __('ui.register') }} - Presto">
    <section class="auth-panel">
        <h1>{{ __('ui.register') }}</h1>

        <form method="POST" action="{{ route('register') }}" class="form">
            @csrf

            <label>
                {{ __('ui.name') }}
                <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label>
                {{ __('ui.email') }}
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label>
                {{ __('ui.password') }}
                <input type="password" name="password" required>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label>
                {{ __('ui.confirm_password') }}
                <input type="password" name="password_confirmation" required>
            </label>

            <button type="submit" class="primary-button">{{ __('ui.register') }}</button>
        </form>
    </section>
</x-layouts.app>
