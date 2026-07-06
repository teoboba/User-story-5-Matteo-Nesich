<x-layouts.app title="{{ $category->name }} - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Categoria</p>
            <h1>{{ $category->name }}</h1>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty-state">
                <p>Non ci sono ancora annunci in questa categoria.</p>
                <a class="primary-button" href="{{ route('announcements.index') }}">Torna agli annunci</a>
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
