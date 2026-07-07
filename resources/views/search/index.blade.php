<x-layouts.app title="Cerca annunci - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Ricerca</p>
            <h1>Cerca annunci</h1>
        </div>

        <form method="GET" action="{{ route('search.index') }}" class="search-panel">
            <label>
                Cosa stai cercando?
                <input type="search" name="q" value="{{ $search }}" placeholder="Titolo, descrizione o categoria">
            </label>
            <button type="submit" class="primary-button">Cerca</button>
        </form>

        @if ($search === '')
            <div class="empty-state">
                <p>Inserisci una parola chiave per cercare tra titolo, descrizione e categoria.</p>
            </div>
        @elseif ($announcements->isEmpty())
            <div class="empty-state">
                <p>Nessun annuncio trovato per "{{ $search }}".</p>
                <a class="primary-button" href="{{ route('announcements.index') }}">Torna agli annunci</a>
            </div>
        @else
            <p class="result-count">
                Risultati per "{{ $search }}": {{ $announcements->total() }}
            </p>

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
