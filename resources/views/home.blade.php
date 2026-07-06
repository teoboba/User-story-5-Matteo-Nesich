<x-layouts.app title="Presto - Annunci">
    <section class="hero">
        <div>
            <p class="eyebrow">Mercatino online</p>
            <h1>Dai nuova vita agli oggetti che non usi piu.</h1>
            <p class="hero-copy">
                Crea un annuncio con titolo, prezzo, descrizione e categoria. Gli utenti registrati possono pubblicare subito.
            </p>
            <a class="primary-button" href="{{ route('announcements.create') }}">Inserisci annuncio</a>
        </div>
    </section>

    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Ultimi annunci</p>
            <h2>Le novita appena pubblicate</h2>
        </div>

        @if ($latestAnnouncements->isEmpty())
            <div class="empty-state">
                <p>Non ci sono ancora annunci pubblicati.</p>
                <a class="primary-button" href="{{ route('announcements.create') }}">Pubblica il primo annuncio</a>
            </div>
        @else
            <div class="announcement-grid">
                @foreach ($latestAnnouncements as $announcement)
                    <article class="announcement-card">
                        <a href="{{ route('announcements.show', $announcement) }}">
                            <span class="category-pill">{{ $announcement->category->name }}</span>
                            <h3>{{ $announcement->title }}</h3>
                            <p class="price">{{ number_format($announcement->price, 2, ',', '.') }} euro</p>
                        </a>
                    </article>
                @endforeach
            </div>

            <a class="secondary-link" href="{{ route('announcements.index') }}">Vedi tutti gli annunci</a>
        @endif
    </section>
</x-layouts.app>
