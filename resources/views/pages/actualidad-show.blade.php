@extends('layouts.index')

@section('title', $publication->title . ' | Comunidad Informada')
@section('meta_description', $publication->summary ?: \Illuminate\Support\Str::limit(strip_tags($publication->content), 160))

@section('content')
<div class="page-header">
    <div class="wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('index') }}"><i class="fa fa-home me-1" aria-hidden="true"></i>Inicio</a>
            <span>/</span>
            <a href="{{ route('actualidad') }}">Actualidad</a>
            <span>/</span>
            <span>{{ \Illuminate\Support\Str::limit($publication->title, 50) }}</span>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="glass-pill glass-pill-gold">{{ $publication->category }}</span>
            <span class="glass-pill">
                <i class="fa fa-calendar me-1" aria-hidden="true"></i>
                {{ $publication->published_at ? $publication->published_at->format('d/m/Y') : $publication->created_at->format('d/m/Y') }}
            </span>
            @if($publication->author)
                <span class="glass-pill">
                    <i class="fa fa-user me-1" aria-hidden="true"></i>
                    {{ $publication->author->name }}
                </span>
            @endif
        </div>
        <h1 class="page-header-title serif">{{ $publication->title }}</h1>
        @if($publication->summary)
            <p class="page-header-subtitle">{{ $publication->summary }}</p>
        @endif
    </div>
</div>

<div class="relief-divider" aria-hidden="true"></div>

<section class="section">
    <div class="wrap" style="max-width: 960px;">
        <article class="glass-card p-4 p-md-5 mb-5">
            @if($publication->image_url)
                <div class="mb-4 position-relative rounded-4 overflow-hidden shadow-sm">
                    <img src="{{ $publication->image_url }}" alt="{{ $publication->title }}" class="w-100 object-fit-cover" style="max-height: 480px; cursor: zoom-in;" loading="eager">
                    <button type="button" class="btn btn-sm btn-projection position-absolute bottom-0 end-0 m-3" data-media-type="image" data-media-src="{{ $publication->image_url }}" data-media-title="{{ $publication->title }}" aria-label="Ampliar imagen de {{ $publication->title }}">
                        <i class="fa fa-expand me-1" aria-hidden="true"></i> Ampliar imagen
                    </button>
                </div>
            @endif

            <div class="publication-full-body fs-6" style="color: var(--text-main); line-height: 1.85;">
                {!! nl2br(e($publication->content)) !!}
            </div>

            @if($publication->attachment_url)
                <div class="mt-4 pt-4 border-top" style="border-color: var(--line) !important;">
                    <div class="p-3 p-md-4 rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: rgba(23, 45, 77, 0.05); border: 1px solid var(--line);">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white border flex-shrink-0" style="width: 46px; height: 46px; color: var(--brand-primary);">
                                <i class="fa fa-paperclip fa-lg" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="fw-bold text-dark text-truncate">{{ $publication->attachment_name ?? 'Documento anexo institucional' }}</div>
                                <div class="small text-muted">
                                    Archivo adjunto oficial
                                    @if($publication->attachment_size)
                                        &bull; {{ number_format($publication->attachment_size / 1024, 1) }} KB
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a href="{{ $publication->attachment_url }}" target="_blank" rel="noopener noreferrer" download class="btn btn-main btn-water">
                            <i class="fa fa-download me-1" aria-hidden="true"></i> Descargar anexo
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-4 pt-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-color: var(--line) !important;">
                <a href="{{ route('actualidad') }}" class="btn btn-ghost btn-water">
                    <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a Actualidad
                </a>
                <a href="{{ route('contacto') }}" class="btn btn-main btn-water">
                    <i class="fa fa-envelope me-1" aria-hidden="true"></i> Consultar sobre esta publicación
                </a>
            </div>
        </article>

        @if(isset($relatedPublications) && $relatedPublications->isNotEmpty())
            <div class="section-header mb-4">
                <span class="kicker">Comunidad Informada</span>
                <h2 class="section-title serif">Otras publicaciones recientes</h2>
            </div>
            <div class="row g-4">
                @foreach($relatedPublications as $rel)
                    <div class="col-md-4">
                        <article class="news-card h-100 d-flex flex-column">
                            @if($rel->image_url)
                                <div class="mb-3 rounded-4 overflow-hidden" style="height: 150px;">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                </div>
                            @endif
                            <span class="news-date">{{ $rel->category }} · {{ $rel->published_at ? $rel->published_at->format('d/m/Y') : $rel->created_at->format('d/m/Y') }}</span>
                            <h3 class="h5">{{ $rel->title }}</h3>
                            <p class="flex-grow-1 small">{{ $rel->summary ?: \Illuminate\Support\Str::limit($rel->content, 100) }}</p>
                            <a class="read-more mt-2" href="{{ route('actualidad.show', $rel->slug) }}">Más información <i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
