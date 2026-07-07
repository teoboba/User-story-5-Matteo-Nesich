<x-layouts.app title="Lavora con noi - Presto">
    <section class="form-page">
        <div class="section-heading compact-heading">
            <p class="eyebrow">{{ __('ui.team_presto') }}</p>
            <h1>{{ __('ui.work_with_us') }}</h1>
        </div>

        <div class="form-shell">
            @if (session('success'))
                <div class="success-message">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('work-with-us.store') }}" class="form">
                @csrf

                <label>
                    {{ __('ui.introduce_yourself') }}
                    <textarea name="message" rows="7" placeholder="{{ __('ui.work_placeholder') }}" required>{{ old('message') }}</textarea>
                    @error('message') <span class="error">{{ $message }}</span> @enderror
                </label>

                <button type="submit" class="primary-button">{{ __('ui.send_request') }}</button>
            </form>
        </div>
    </section>
</x-layouts.app>
