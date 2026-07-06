<x-layouts.app title="Area revisore - Presto">
    <section class="content-section">
        <div class="section-heading compact-heading">
            <p class="eyebrow">Area revisore</p>
            <h1>Annunci da revisionare</h1>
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
            <button type="submit" class="secondary-button">Annulla ultima operazione</button>
        </form>

        @if (! $announcement)
            <div class="empty-state">
                <p>Non ci sono annunci da revisionare.</p>
            </div>
        @else
            <article class="review-panel">
                <div class="placeholder-carousel" aria-label="Foto segnaposto dell'annuncio">
                    <div class="placeholder-slide">
                        <span>Foto 1</span>
                    </div>
                    <div class="placeholder-slide">
                        <span>Foto 2</span>
                    </div>
                    <div class="placeholder-slide">
                        <span>Foto 3</span>
                    </div>
                </div>

                <div class="detail-panel">
                    <span class="category-pill">{{ $announcement->category->name }}</span>
                    <h2>{{ $announcement->title }}</h2>
                    <p class="detail-price">{{ number_format($announcement->price, 2, ',', '.') }} euro</p>
                    <div class="detail-meta">
                        <span>Pubblicato da {{ $announcement->user->name }}</span>
                        <span>{{ $announcement->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="description-box">
                        <h3>Descrizione</h3>
                        <p>{{ $announcement->description }}</p>
                    </div>

                    <div class="review-actions">
                        <form method="POST" action="{{ route('revisor.announcements.accept', $announcement) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="primary-button">Accetta annuncio</button>
                        </form>

                        <form method="POST" action="{{ route('revisor.announcements.reject', $announcement) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="danger-button">Rifiuta annuncio</button>
                        </form>
                    </div>
                </div>
            </article>
        @endif
    </section>
</x-layouts.app>
