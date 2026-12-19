@extends('layouts.index')

@section('title', 'Galería | Consejo Comunitario Zanjón de Garrapatero')
@section('meta_description', 'Archivo fotográfico y memoria visual de la gente, paisajes, encuentros comunitarios y cultura afro en el Zanjón de Garrapatero.')

@section('content')
<div class="page-header">
    <div class="wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('index') }}"><i class="fa fa-home me-1" aria-hidden="true"></i>Inicio</a>
            <span>/</span>
            <span>Galería</span>
        </nav>
        <span class="glass-pill glass-pill-gold mb-2">04 · Archivo visual y fotográfico</span>
        <h1 class="page-header-title serif">Rostros, paisajes y memoria viva.</h1>
        <p class="page-header-subtitle">
            Una colección audiovisual para cuidar, visibilizar y celebrar la identidad de nuestra comunidad afrocolombiana y la riqueza de nuestras tierras.
        </p>
    </div>
</div>

{{-- Separador con Efecto de Relieve y Dota / Gota Central --}}
<div class="relief-divider" aria-hidden="true"></div>

<section class="section">
    <div class="wrap">
        {{-- Carrusel Destacado de Galería --}}
        @php
            $carouselPhotos = (isset($images) && $images->isNotEmpty()) ? $images : collect([
                (object)['file_url' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1400&q=85', 'title' => 'Territorio que se cuida y protege', 'caption' => 'Montañas, cuencas hídricas y senderos ancestrales del Zanjón de Garrapatero'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1400&q=85', 'title' => 'Encuentro y participación democrática', 'caption' => 'Familias y líderes reunidos en asamblea comunitaria'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1400&q=85', 'title' => 'Cultura viva y saberes ancestrales', 'caption' => 'Música afro, danza tradicional y memoria colectiva'],
            ]);
        @endphp

        <div id="galeriaFeaturedCarousel" class="carousel slide carousel-fade media-showcase-carousel mb-5" data-bs-ride="carousel" data-bs-interval="5500">
            <div class="carousel-indicators carousel-indicators-glass">
                @foreach($carouselPhotos as $idx => $photo)
                    <button type="button" data-bs-target="#galeriaFeaturedCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Foto {{ $loop->iteration }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner rounded-4 overflow-hidden shadow-lg">
                @foreach($carouselPhotos as $photo)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="media-carousel-frame">
                            <img src="{{ $photo->file_url }}" alt="{{ $photo->title }}" class="w-100 h-100 object-fit-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            <div class="media-carousel-overlay"></div>
                            <div class="media-carousel-caption">
                                <span class="projection-badge mb-2"><span class="dot-live"></span> Fotografía Destacada</span>
                                <h2 class="serif text-white mb-1">{{ $photo->title }}</h2>
                                <p class="text-white-50 mb-3 small">{{ $photo->caption ?: $photo->title }}</p>
                                <button type="button" class="btn btn-glass btn-projection" data-media-type="image" data-media-src="{{ $photo->file_url }}" data-media-title="{{ $photo->title }}">
                                    <i class="fa fa-expand me-1" aria-hidden="true"></i> Ampliar fotografía
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-glass prev" type="button" data-bs-target="#galeriaFeaturedCarousel" data-bs-slide="prev" aria-label="Anterior fotografía">
                <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button class="carousel-control-glass next" type="button" data-bs-target="#galeriaFeaturedCarousel" data-bs-slide="next" aria-label="Siguiente fotografía">
                <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        @php
            $galleryPhotos = (isset($images) && $images->isNotEmpty()) ? $images : collect([
                (object)['file_url' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85', 'title' => 'Territorio que se cuida y protege', 'caption' => 'Territorio que se cuida y protege', 'category' => 'Territorio'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=85', 'title' => 'Encuentro y participación democrática', 'caption' => 'Encuentro y participación democrática', 'category' => 'Comunidad'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=85', 'title' => 'Cultura viva y saberes ancestrales', 'caption' => 'Cultura viva y saberes ancestrales', 'category' => 'Cultura'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1474511320723-9a56873867b5?auto=format&fit=crop&w=800&q=85', 'title' => 'Memoria del paisaje y caminos veredales', 'caption' => 'Memoria del paisaje y caminos veredales', 'category' => 'Territorio'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=800&q=85', 'title' => 'Organización, juventud y futuro', 'caption' => 'Organización, juventud y futuro', 'category' => 'Comunidad'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=85', 'title' => 'Minga de siembra y protección de fuentes de agua', 'caption' => 'Minga de siembra y protección de fuentes de agua', 'category' => 'Territorio'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1576267423445-b2e0074d68a4?auto=format&fit=crop&w=800&q=85', 'title' => 'Transmisión oral y sabiduría de mayores', 'caption' => 'Transmisión oral y sabiduría de mayores', 'category' => 'Cultura'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=85', 'title' => 'Amanecer en las vegas de El Palmar', 'caption' => 'Amanecer en las vegas de El Palmar', 'category' => 'Territorio'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=900&q=85', 'title' => 'Jornada de integración comunitaria juvenil', 'caption' => 'Jornada de integración comunitaria juvenil', 'category' => 'Comunidad'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=85', 'title' => 'Soberanía alimentaria y cocina tradicional', 'caption' => 'Soberanía alimentaria y cocina tradicional', 'category' => 'Cultura'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=900&q=85', 'title' => 'Quebradas y nacimientos de Santa Lucía', 'caption' => 'Quebradas y nacimientos de Santa Lucía', 'category' => 'Territorio'],
                (object)['file_url' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=85', 'title' => 'Taller comunitario de formación territorial', 'caption' => 'Taller comunitario de formación territorial', 'category' => 'Comunidad'],
            ]);
            $initialVisibleCount = 6;
            $totalPhotos = $galleryPhotos->count();
        @endphp

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex gap-2 flex-wrap" id="galleryCategoryTabs" role="group" aria-label="Filtro de fotografías">
                <button type="button" class="vista2-tab-btn is-active" data-gallery-filter="all">Últimas fotos</button>
                <button type="button" class="vista2-tab-btn" data-gallery-filter="territorio">Territorio</button>
                <button type="button" class="vista2-tab-btn" data-gallery-filter="comunidad">Comunidad</button>
                <button type="button" class="vista2-tab-btn" data-gallery-filter="cultura">Cultura</button>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="small text-secondary" id="galleryCountStatus">
                    Mostrando {{ min($initialVisibleCount, $totalPhotos) }} de {{ $totalPhotos }} fotografías
                </span>
                @if($totalPhotos > $initialVisibleCount)
                    <button type="button" class="btn btn-sm btn-main btn-water" id="galleryShowAllBtn">
                        <i class="fa fa-th me-1" aria-hidden="true"></i> Ver todo ({{ $totalPhotos }})
                    </button>
                @endif
            </div>
        </div>

        <div class="gallery-grid mb-4" id="galleryGrid">
            @foreach($galleryPhotos as $index => $img)
                @php
                    $isDeferred = $index >= $initialVisibleCount;
                    $categorySlug = strtolower((string) ($img->category ?? 'general'));
                @endphp
                <figure class="gallery-item {{ $isDeferred ? 'is-deferred d-none' : '' }}" data-gallery-category="{{ $categorySlug }}">
                    <img src="{{ $img->file_url }}" alt="{{ $img->title }}" loading="lazy">
                    <figcaption>{{ $img->caption ?: $img->title }}</figcaption>
                </figure>
            @endforeach
        </div>

        @if($totalPhotos > $initialVisibleCount)
            <div id="galleryScrollSentinel" class="text-center py-3 text-secondary small">
                <i class="fa fa-arrow-circle-down me-1" aria-hidden="true"></i> Desliza hacia abajo para cargar más fotografías o pulsa <strong>Ver todo</strong>.
            </div>
        @endif
    </div>
</section>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('galleryGrid');
    if (!grid) return;

    const items = Array.from(grid.querySelectorAll('.gallery-item'));
    const statusEl = document.getElementById('galleryCountStatus');
    const showAllBtn = document.getElementById('galleryShowAllBtn');
    const sentinel = document.getElementById('galleryScrollSentinel');
    const tabs = document.querySelectorAll('#galleryCategoryTabs [data-gallery-filter]');
    let activeFilter = 'all';
    const batchSize = 6;

    const updateCounter = () => {
        const matching = items.filter((el) => activeFilter === 'all' || (el.dataset.galleryCategory || '').includes(activeFilter));
        const visible = matching.filter((el) => !el.classList.contains('d-none'));
        if (statusEl) {
            statusEl.textContent = `Mostrando ${visible.length} de ${matching.length} fotografías`;
        }
        const hasMore = matching.some((el) => el.classList.contains('is-deferred'));
        if (showAllBtn) showAllBtn.classList.toggle('d-none', !hasMore);
        if (sentinel) sentinel.classList.toggle('d-none', !hasMore);
    };

    const revealNextBatch = (count = batchSize) => {
        const deferred = items.filter((el) => el.classList.contains('is-deferred') && (activeFilter === 'all' || (el.dataset.galleryCategory || '').includes(activeFilter)));
        deferred.slice(0, count).forEach((el) => {
            el.classList.remove('is-deferred', 'd-none');
        });
        updateCounter();
    };

    showAllBtn?.addEventListener('click', () => {
        revealNextBatch(items.length);
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            tabs.forEach((t) => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            activeFilter = tab.dataset.galleryFilter || 'all';
            items.forEach((el) => {
                const matches = activeFilter === 'all' || (el.dataset.galleryCategory || '').includes(activeFilter);
                if (!matches) {
                    el.classList.add('d-none');
                } else if (!el.classList.contains('is-deferred')) {
                    el.classList.remove('d-none');
                }
            });
            updateCounter();
        });
    });

    if (sentinel && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                revealNextBatch(batchSize);
            }
        }, { rootMargin: '140px' });
        observer.observe(sentinel);
    }

    updateCounter();
});
</script>
@endpush
@endsection
