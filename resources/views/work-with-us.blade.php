<x-layouts.app title="Lavora con noi - Presto">
    <section class="form-page">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Team Presto</p>
            <h1>Lavora con noi</h1>
        </div>

        <div class="form-shell">
            @if (session('success'))
                <div class="success-message">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('work-with-us.store') }}" class="form">
                @csrf

                <label>
                    Presentati al team
                    <textarea name="message" rows="7" placeholder="Raccontaci perche vuoi diventare revisore" required>{{ old('message') }}</textarea>
                    @error('message') <span class="error">{{ $message }}</span> @enderror
                </label>

                <button type="submit" class="primary-button">Invia richiesta</button>
            </form>
        </div>
    </section>
</x-layouts.app>
