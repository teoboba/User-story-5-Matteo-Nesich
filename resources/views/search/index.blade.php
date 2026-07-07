<x-layouts.app title="Cerca annunci - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">{{ __('ui.search') }}</p>
            <h1>{{ __('ui.search_heading') }}</h1>
        </div>

        <form method="GET" action="{{ route('search.index') }}" class="search-panel">
            <label>
                {{ __('ui.what_search') }}
                <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('ui.search_placeholder') }}">
            </label>
            <button type="submit" class="primary-button">{{ __('ui.search') }}</button>
        </form>

        @if ($search === '')
            <div class="empty-state">
                <p>{{ __('ui.search_empty') }}</p>
            </div>
        @elseif ($announcements->isEmpty())
            <div class="empty-state">
                <p>{{ __('ui.no_results', ['search' => $search]) }}</p>
                <a class="primary-button" href="{{ route('announcements.index') }}">{{ __('ui.back_to_ads') }}</a>
            </div>
        @else
            <p class="result-count">
                {{ __('ui.results_for', ['search' => $search, 'total' => $announcements->total()]) }}
            </p>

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
