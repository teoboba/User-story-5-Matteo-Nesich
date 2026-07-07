<x-layouts.app title="{{ $announcement->title }} - Presto">
    <section class="detail-layout">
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

        <article class="detail-panel">
            <a class="category-pill" href="{{ route('categories.show', $announcement->category) }}">
                {{ $announcement->category->name }}
            </a>

            <h1>{{ $announcement->title }}</h1>
            <p class="detail-price">{{ number_format($announcement->price, 2, ',', '.') }} {{ __('ui.price_currency') }}</p>

            <div class="detail-meta">
                <span>{{ __('ui.published_by') }} {{ $announcement->user->name }}</span>
                <span>{{ $announcement->created_at->format('d/m/Y') }}</span>
            </div>

            <div class="description-box">
                <h2>{{ __('ui.description') }}</h2>
                <p>{{ $announcement->description }}</p>
            </div>
        </article>
    </section>
</x-layouts.app>
