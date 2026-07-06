<x-layouts.app title="Tutti gli annunci - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Annunci</p>
            <h1>Tutti gli annunci</h1>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty-state">
                <p>Non ci sono ancora annunci pubblicati.</p>
                <a class="primary-button" href="{{ route('announcements.create') }}">Inserisci annuncio</a>
            </div>
        @else
            <div class="announcement-grid">
                @foreach ($announcements as $announcement)
                    <article class="announcement-card">
                        <a href="{{ route('announcements.show', $announcement) }}">
                            <span class="category-pill">{{ $announcement->category->name }}</span>
                            <h2>{{ $announcement->title }}</h2>
                            <p class="price">{{ number_format($announcement->price, 2, ',', '.') }} euro</p>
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
