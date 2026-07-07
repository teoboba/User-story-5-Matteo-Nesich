<x-layouts.app title="Area revisore - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">{{ __('ui.revisor_area') }}</p>
            <h1>{{ __('ui.review_ads') }}</h1>
        </div>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('revisor.undo') }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary-button">{{ __('ui.undo_last') }}</button>
        </form>

        @if (! $announcement)
            <div class="empty-state">
                <p>{{ __('ui.no_review_ads') }}</p>
            </div>
        @else
            <article class="review-panel">
                <div class="placeholder-carousel" aria-label="Foto segnaposto dell'annuncio">
                    <div class="placeholder-slide">
                        <span>{{ __('ui.photo') }} 1</span>
                    </div>
                    <div class="placeholder-slide">
                        <span>{{ __('ui.photo') }} 2</span>
                    </div>
                    <div class="placeholder-slide">
                        <span>{{ __('ui.photo') }} 3</span>
                    </div>
                </div>

                <div class="detail-panel">
                    <span class="category-pill">{{ $announcement->category->name }}</span>
                    <h2>{{ $announcement->title }}</h2>
                    <p class="detail-price">{{ number_format($announcement->price, 2, ',', '.') }} {{ __('ui.price_currency') }}</p>
                    <div class="detail-meta">
                        <span>{{ __('ui.published_by') }} {{ $announcement->user->name }}</span>
                        <span>{{ $announcement->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="description-box">
                        <h3>{{ __('ui.description') }}</h3>
                        <p>{{ $announcement->description }}</p>
                    </div>

                    <div class="review-actions">
                        <form method="POST" action="{{ route('revisor.announcements.accept', $announcement) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="primary-button">{{ __('ui.accept_ad') }}</button>
                        </form>

                        <form method="POST" action="{{ route('revisor.announcements.reject', $announcement) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="danger-button">{{ __('ui.reject_ad') }}</button>
                        </form>
                    </div>
                </div>
            </article>
        @endif
    </section>
</x-layouts.app>
