<x-layouts.app title="Presto - Annunci">
    <section class="hero">
        <div>
            <p class="eyebrow">{{ __('ui.marketplace') }}</p>
            <h1>{{ __('ui.hero_title') }}</h1>
            <p class="hero-copy">
                {{ __('ui.hero_text') }}
            </p>
            <a class="primary-button" href="{{ route('announcements.create') }}">{{ __('ui.create_ad') }}</a>
        </div>
    </section>

    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">{{ __('ui.latest_ads') }}</p>
            <h2>{{ __('ui.latest_news') }}</h2>
        </div>

        @if ($latestAnnouncements->isEmpty())
            <div class="empty-state">
                <p>{{ __('ui.no_ads') }}</p>
                <a class="primary-button" href="{{ route('announcements.create') }}">{{ __('ui.publish_first_ad') }}</a>
            </div>
        @else
            <div class="announcement-grid">
                @foreach ($latestAnnouncements as $announcement)
                    <article class="announcement-card">
                        <a href="{{ route('announcements.show', $announcement) }}">
                            <span class="category-pill">{{ $announcement->category->name }}</span>
                            <h3>{{ $announcement->title }}</h3>
                            <p class="price">{{ number_format($announcement->price, 2, ',', '.') }} {{ __('ui.price_currency') }}</p>
                        </a>
                    </article>
                @endforeach
            </div>

            <a class="secondary-link" href="{{ route('announcements.index') }}">{{ __('ui.see_all_ads') }}</a>
        @endif
    </section>
</x-layouts.app>
