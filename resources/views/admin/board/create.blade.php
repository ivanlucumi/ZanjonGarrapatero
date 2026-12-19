@extends('layouts.admin')

@section('title', 'Registrar Autoridad o Directivo')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.board.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a Autoridades
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Registrar Autoridad Tradicional o Directivo</h2>
            <p class="text-muted small mb-0">Esta información se presentará en la estructura organizativa de la página Nosotros.</p>
        </div>
    </div>

    <form action="{{ route('admin.board.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. IDENTIDAD Y ROL --}}
        <x-admin.form-card title="Identidad y Representación Étnica" icon="fa-id-badge" kicker="01 · Datos Principales">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="name" label="Nombre y Apellidos" icon="fa-user-o" placeholder="Ej. Amalia Mina Lucumí" required />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="role_title" label="Cargo o Designación Étnica" icon="fa-trophy" placeholder="Ej. Gobernador Mayor, Coordinadora de Sabedoras..." required />
                </div>
                <div class="col-md-6">
                    <x-admin.select name="committee" label="Ubicación en el Organigrama" icon="fa-sitemap" required>
                        @foreach(\App\Models\BoardMember::ORGANIGRAMA_INSTANCES as $instance)
                            <option value="{{ $instance }}" {{ old('committee', 'Junta Directiva') === $instance ? 'selected' : '' }}>{{ $instance }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-6">
                    <x-admin.input name="vereda" label="Vereda de Origen o Residencia" icon="fa-map-marker" placeholder="Ej. El Palmar, Santa Lucía..." />
                </div>
            </div>
        </x-admin.form-card>

        {{-- 2. CONTACTO Y VISIBILIDAD --}}
        <x-admin.form-card title="Canales de Enlace y Parámetros" icon="fa-phone" kicker="02 · Contacto & Orden">
            <div class="row g-3">
                <div class="col-md-5">
                    <x-admin.input name="email" type="email" label="Correo Electrónico" icon="fa-envelope-o" placeholder="autoridad@zanjon.gov.co" />
                </div>
                <div class="col-md-4">
                    <x-admin.input name="phone" label="Teléfono de Contacto" icon="fa-phone" placeholder="Ej. 312 890 1234" />
                </div>
                <div class="col-md-3">
                    <x-admin.input name="sort_order" type="number" label="Orden en Organigrama" icon="fa-sort-numeric-asc" value="0" />
                </div>
                <div class="col-12">
                    <div class="alert alert-success-subtle border border-success-subtle small mb-0">
                        <i class="fa fa-bolt text-success me-1" aria-hidden="true"></i>
                        Al guardar, la persona se <strong>publicará automáticamente</strong> en la ubicación seleccionada del organigrama.
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        {{-- 3. FOTOGRAFÍA Y BIOGRAFÍA --}}
        <x-admin.form-card title="Retrato y Trayectoria Comunitaria" icon="fa-picture-o" kicker="03 · Imagen & Biografía">
            <div class="row g-3">
                <div class="col-md-7">
                    <x-admin.dropzone name="photo_file" label="Fotografía de la Autoridad" accept="image/*" badge="Optimización WebP cuadrada • Máx 10 MB" />
                </div>
                <div class="col-md-5">
                    <x-admin.input name="photo_url" label="O bien, enlace web externo" icon="fa-link" placeholder="https://ejemplo.com/fotos/directivo.jpg" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="bio" label="Reseña Biográfica y Liderazgo Comunitario" placeholder="Trayectoria organizativa, saberes ancestrales o papel desempeñado en la comunidad..." rows="3" />
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.board.index') }}" submitText="Guardar Autoridad" icon="fa-user-circle-o" />
    </form>
</div>
@endsection
