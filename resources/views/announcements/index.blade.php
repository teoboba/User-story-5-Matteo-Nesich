<x-layouts.app title="Tutti gli annunci - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">{{ __('ui.ads') }}</p>
            <h1>{{ __('ui.all_ads') }}</h1>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty-state">
                <p>{{ __('ui.no_ads') }}</p>
                <a class="primary-button" href="{{ route('announcements.create') }}">{{ __('ui.create_ad') }}</a>
            </div>
        @else
            <div class="announcement-grid">
                @foreach ($announcements as $announcement)
                    <article class="announcement-card">
                        <a href="{{ route('announcements.show', $announcement) }}">
                            <span class="category-pill">{{ $announcement->category->name }}</span>
                            <h2>{{ $announcement->title }}</h2>
                            <p class="price">{{ number_format($announcement->price, 2, ',', '.') }} {{ __('ui.price_currency') }}</p>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="pagination-wrap">
                {{ $announcements->links() }}
            </div>
        @endif
    </section>
</x-layouts.app>
