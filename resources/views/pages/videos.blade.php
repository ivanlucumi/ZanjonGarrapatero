@extends('layouts.index')

@section('title', 'Videos | Consejo Comunitario Zanjón de Garrapatero')
@section('meta_description', 'Videoteca comunitaria y testimonios audiovisuales de los mayores, la Guardia Cimarrona y la cultura en el Consejo Comunitario Zanjón de Garrapatero.')

@section('content')
<div class="page-header">
    <div class="wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('index') }}"><i class="fa fa-home me-1" aria-hidden="true"></i>Inicio</a>
            <span>/</span>
            <span>Video</span>
        </nav>
        <span class="glass-pill glass-pill-gold mb-2">06 · Videoteca y testimonios</span>
        <h1 class="page-header-title serif">La voz del territorio en movimiento.</h1>
        <p class="page-header-subtitle">
            Un archivo en imágenes y sonido para que los relatos, cantos, asambleas y recorridos de nuestra comunidad queden grabados en la memoria colectiva.
        </p>
    </div>
</div>

{{-- Separador con Efecto de Relieve y Dota / Gota Central --}}
<div class="relief-divider" aria-hidden="true"></div>

<section class="section">
    <div class="wrap">
        {{-- Carrusel Destacado de Videos --}}
        @php
            $carouselVideos = (isset($videos) && $videos->isNotEmpty()) ? $videos : collect([
                (object)[
                    'file_url' => asset('video/actividad-destacada.mp4'),
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1400&q=85',
                    'title' => 'Zanjón de Garrapatero: raíces, resistencia y autonomía',
                    'caption' => 'Registro audiovisual con mayoras y sabedores de El Palmar y Santa Lucía sobre la historia y defensa del territorio.',
                    'duration' => '12 min',
                ],
                (object)[
                    'file_url' => asset('video/guardia.mp4'),
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1400&q=85',
                    'title' => 'Recorridos de la Guardia Cimarrona',
                    'caption' => 'Custodia comunitaria, linderos y ejercicio de soberanía pacífica en el territorio colectivo.',
                    'duration' => '8 min',
                ],
                (object)[
                    'file_url' => asset('video/cultura.mp4'),
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1400&q=85',
                    'title' => 'Cantos de Buga y Tambores Vivos',
                    'caption' => 'Ritmos tradicionales y saberes transmitidos por las cantoras del Zanjón de Garrapatero.',
                    'duration' => '6 min',
                ],
            ]);
        @endphp

        <div id="videosFeaturedCarousel" class="carousel slide carousel-fade media-showcase-carousel mb-5" data-bs-ride="carousel" data-bs-interval="6500">
            <div class="carousel-indicators carousel-indicators-glass">
                @foreach($carouselVideos as $idx => $vidItem)
                    <button type="button" data-bs-target="#videosFeaturedCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Video {{ $loop->iteration }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner rounded-4 overflow-hidden shadow-lg">
                @foreach($carouselVideos as $vidItem)
                    @php
                        $isExternalVideo = preg_match('/(youtube\.com|youtu\.be|vimeo\.com)/i', (string) $vidItem->file_url);
                    @endphp
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="media-carousel-frame position-relative">
                            @if(!$isExternalVideo && $vidItem->file_url)
                                <video class="w-100 h-100 object-fit-cover js-autoplay-video" autoplay muted loop playsinline preload="auto">
                                    <source src="{{ $vidItem->file_url }}" type="video/mp4">
                                </video>
                                <button type="button" class="video-audio-toggle" aria-pressed="false" aria-label="Activar audio del video">
                                    <i class="fa fa-volume-off" aria-hidden="true"></i>
                                    <span>Silenciado · Clic para audio</span>
                                </button>
                            @else
                                <img src="{{ $vidItem->thumbnail_url ?: 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1400&q=85' }}" alt="{{ $vidItem->title }}" class="w-100 h-100 object-fit-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            @endif
                            <div class="media-carousel-overlay"></div>
                            <div class="media-carousel-caption">
                                <span class="projection-badge mb-2"><span class="dot-live"></span> Video Comunitario · {{ $vidItem->duration ?? 'HD' }}</span>
                                <h2 class="serif text-white mb-2">{{ $vidItem->title }}</h2>
                                <p class="text-white-50 mb-3" style="max-width: 620px;">{{ $vidItem->caption ?? 'Registro territorial audiovisual.' }}</p>
                                <button type="button" class="btn btn-main" data-video-src="{{ $vidItem->file_url }}" data-media-title="{{ $vidItem->title }}">
                                    <i class="fa fa-play-circle me-2" aria-hidden="true"></i> Reproducir Video
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-glass prev" type="button" data-bs-target="#videosFeaturedCarousel" data-bs-slide="prev" aria-label="Video anterior">
                <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button class="carousel-control-glass next" type="button" data-bs-target="#videosFeaturedCarousel" data-bs-slide="next" aria-label="Siguiente video">
                <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        {{-- Video Principal Destacado Luminoso --}}
        <div class="glass-card p-4 p-lg-5 mb-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div class="gallery-item video-card js-autoplay-video-box position-relative w-100 rounded-4 overflow-hidden" style="aspect-ratio: 16 / 9;">
                        <video class="w-100 h-100 object-fit-cover js-autoplay-video" autoplay muted loop playsinline preload="auto">
                            <source src="{{ asset('video/actividad-destacada.mp4') }}" type="video/mp4">
                        </video>
                        <button type="button" class="video-audio-toggle" aria-pressed="false" aria-label="Activar audio del video">
                            <i class="fa fa-volume-off" aria-hidden="true"></i>
                            <span>Silenciado · Clic para audio</span>
                        </button>
                        <span class="gallery-item figcaption">Documental: Zanjón de Garrapatero — clic para audio</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <span class="glass-pill glass-pill-gold mb-3">Producción destacada</span>
                    <h2 class="serif h3 mb-3" style="color: var(--brand-primary);">Zanjón de Garrapatero: raíces, resistencia y autonomía</h2>
                    <p class="mb-4" style="color: var(--text-muted); line-height: 1.7;">
                        Este registro audiovisual compila entrevistas a mayoras y sabedores de El Palmar y Santa Lucía, relatando cómo se poblaron las riberas del zanjón y cómo se han defendido los linderos comunitarios a lo largo de las décadas.
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge border px-3 py-2" style="background: rgba(23, 45, 77, 0.06); border-color: var(--line) !important; color: var(--brand-primary);"><i class="fa fa-clock-o me-1" style="color: var(--brand-accent);" aria-hidden="true"></i>Duración estimada: 12 min</span>
                        <span class="badge border px-3 py-2" style="background: rgba(23, 45, 77, 0.06); border-color: var(--line) !important; color: var(--brand-primary);"><i class="fa fa-video-camera me-1" style="color: var(--brand-accent);" aria-hidden="true"></i>HD 1080p</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Separador con Efecto de Relieve y Dota / Gota Central --}}
        <div class="relief-divider" aria-hidden="true"></div>

        {{-- Lista de Videos Comunitarios --}}
        @php
            $catalogVideos = (isset($videos) && $videos->isNotEmpty()) ? $videos : collect([
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4', 'thumbnail_url' => null, 'title' => 'Recorridos de la Guardia Cimarrona', 'caption' => 'Custodia comunitaria, linderos y ejercicio de soberanía pacífica en el territorio colectivo.', 'category' => 'Territorio'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4', 'thumbnail_url' => null, 'title' => 'Cantos de Buga y Tambores Vivos', 'caption' => 'Ritmos tradicionales y saberes transmitidos por las cantoras del Zanjón de Garrapatero.', 'category' => 'Cultura'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4', 'thumbnail_url' => null, 'title' => 'Acuerdos de Asamblea Comunitaria', 'caption' => 'Resumen de las intervenciones y actas aprobadas por las familias participantes.', 'category' => 'Comunidad'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoy.mp4', 'thumbnail_url' => null, 'title' => 'Minga Ambiental en Santa Lucía', 'caption' => 'Reforestación y cuidado de microcuencas junto a jóvenes y mayores del sector.', 'category' => 'Territorio'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4', 'thumbnail_url' => null, 'title' => 'Encuentro de Mujeres Sabedoras', 'caption' => 'Diálogo de saberes medicinales, partería tradicional y memoria afrocolombiana.', 'category' => 'Cultura'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WeAreGoingOnBullrun.mp4', 'thumbnail_url' => null, 'title' => 'Jornada de Censo Territorial', 'caption' => 'Registro participativo de familias y fortalecimiento de la autonomía veredal.', 'category' => 'Comunidad'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4', 'thumbnail_url' => null, 'title' => 'Caminos Veredales de La Toma', 'caption' => 'Recorrido por las rutas productivas y fincas tradicionales del territorio.', 'category' => 'Territorio'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4', 'thumbnail_url' => null, 'title' => 'Festival Cultural de la Juventud', 'caption' => 'Danza, poesía y música tradicional de las nuevas generaciones del Zanjón.', 'category' => 'Cultura'],
                (object)['file_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4', 'thumbnail_url' => null, 'title' => 'Rendición de Cuentas Comunitaria', 'caption' => 'Informe de gestión colectiva y avances en proyectos productivos.', 'category' => 'Comunidad'],
            ]);
            $initialVideosCount = 6;
            $totalVideosCount = $catalogVideos->count();
        @endphp

        <div class="section-header mb-3">
            <span class="kicker">Catálogo audiovisual</span>
            <h2 class="section-title serif">Registros de asambleas y tradición</h2>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex gap-2 flex-wrap" id="videosCategoryTabs" role="group" aria-label="Filtro de videos">
                <button type="button" class="vista2-tab-btn is-active" data-video-filter="all">Últimos videos</button>
                <button type="button" class="vista2-tab-btn" data-video-filter="territorio">Territorio</button>
                <button type="button" class="vista2-tab-btn" data-video-filter="comunidad">Comunidad</button>
                <button type="button" class="vista2-tab-btn" data-video-filter="cultura">Cultura</button>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="small text-secondary" id="videosCountStatus">
                    Mostrando {{ min($initialVideosCount, $totalVideosCount) }} de {{ $totalVideosCount }} videos
                </span>
                @if($totalVideosCount > $initialVideosCount)
                    <button type="button" class="btn btn-sm btn-main btn-water" id="videosShowAllBtn">
                        <i class="fa fa-play-circle-o me-1" aria-hidden="true"></i> Ver todo ({{ $totalVideosCount }})
                    </button>
                @endif
            </div>
        </div>

        <div class="row g-4 mb-4" id="videosGrid">
            @foreach($catalogVideos as $index => $vid)
                @php
                    $isDeferredVideo = $index >= $initialVideosCount;
                    $isExternalCardVideo = preg_match('/(youtube\.com|youtu\.be|vimeo\.com)/i', (string) $vid->file_url);
                    $videoCategorySlug = strtolower((string) ($vid->category ?? 'general'));
                @endphp
                <div class="col-md-6 col-lg-4 video-catalog-item {{ $isDeferredVideo ? 'is-deferred d-none' : '' }}" data-video-category="{{ $videoCategorySlug }}">
                    <div class="glass-card p-3 h-100">
                        @if(!$isExternalCardVideo && $vid->file_url)
                            <div class="gallery-item video-card js-autoplay-video-box position-relative w-100 rounded-3 overflow-hidden mb-3" style="height: 200px;">
                                <video class="w-100 h-100 object-fit-cover js-autoplay-video" autoplay muted loop playsinline preload="auto">
                                    <source src="{{ $vid->file_url }}" type="video/mp4">
                                </video>
                                <button type="button" class="video-audio-toggle" aria-pressed="false" aria-label="Activar audio del video">
                                    <i class="fa fa-volume-off" aria-hidden="true"></i>
                                    <span>Silenciado · Clic para audio</span>
                                </button>
                            </div>
                        @else
                            <button type="button" class="gallery-item video-card w-100 border-0 p-0 rounded-3 overflow-hidden mb-3" data-video-src="{{ $vid->file_url }}" data-media-title="{{ $vid->title }}">
                                <img src="{{ $vid->thumbnail_url ?: 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $vid->title }}" loading="lazy" style="height: 200px; width: 100%; object-fit: cover;">
                                <span class="play" aria-hidden="true" style="font-size: 2rem;"><i class="fa fa-play" style="width: 54px; height: 54px;" aria-hidden="true"></i></span>
                            </button>
                        @endif
                        <h3 class="h5 mb-2" style="color: var(--brand-primary);">{{ $vid->title }}</h3>
                        <p class="small mb-0" style="color: var(--text-muted);">{{ $vid->caption ?? 'Registro territorial audiovisual.' }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @if($totalVideosCount > $initialVideosCount)
            <div id="videosScrollSentinel" class="text-center py-3 text-secondary small">
                <i class="fa fa-arrow-circle-down me-1" aria-hidden="true"></i> Desliza hacia abajo para cargar más videos o pulsa <strong>Ver todo</strong>.
            </div>
        @endif
    </div>
</section>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('videosGrid');
    if (!grid) return;

    const items = Array.from(grid.querySelectorAll('.video-catalog-item'));
    const statusEl = document.getElementById('videosCountStatus');
    const showAllBtn = document.getElementById('videosShowAllBtn');
    const sentinel = document.getElementById('videosScrollSentinel');
    const tabs = document.querySelectorAll('#videosCategoryTabs [data-video-filter]');
    let activeFilter = 'all';
    const batchSize = 6;

    const updateCounter = () => {
        const matching = items.filter((el) => activeFilter === 'all' || (el.dataset.videoCategory || '').includes(activeFilter));
        const visible = matching.filter((el) => !el.classList.contains('d-none'));
        if (statusEl) {
            statusEl.textContent = `Mostrando ${visible.length} de ${matching.length} videos`;
        }
        const hasMore = matching.some((el) => el.classList.contains('is-deferred'));
        if (showAllBtn) showAllBtn.classList.toggle('d-none', !hasMore);
        if (sentinel) sentinel.classList.toggle('d-none', !hasMore);
    };

    const revealNextBatch = (count = batchSize) => {
        const deferred = items.filter((el) => el.classList.contains('is-deferred') && (activeFilter === 'all' || (el.dataset.videoCategory || '').includes(activeFilter)));
        deferred.slice(0, count).forEach((el) => {
            el.classList.remove('is-deferred', 'd-none');
            const vid = el.querySelector('video.js-autoplay-video');
            if (vid) vid.play().catch(() => { });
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
            activeFilter = tab.dataset.videoFilter || 'all';
            items.forEach((el) => {
                const matches = activeFilter === 'all' || (el.dataset.videoCategory || '').includes(activeFilter);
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
