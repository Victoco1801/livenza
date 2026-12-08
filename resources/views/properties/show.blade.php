@extends('layouts.admin')

@section('content')
@php($mainImage = $property->images->where('is_main', true)->first() ?? $property->images->first())
@php($propertyStatusLabel = $property->property_status === 'available' ? 'Disponible' : ($property->property_status === 'reserved' ? 'Reservado' : ($property->property_status === 'sold' ? 'Vendido' : 'Alquilado')))

<div class="livenza-admin-property-shell">
    <div class="livenza-page-header">
        <div>
            <h1 class="livenza-page-title">{{ $property->title }}</h1>
            <!-- <p class="livenza-page-subtitle">Vista interna de la propiedad con formato compacto.</p> -->
        </div>
        <div class="livenza-table-actions">
            <a href="{{ route('properties.edit', $property) }}" class="livenza-text-action" title="Editar propiedad" aria-label="Editar propiedad">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <a href="{{ route('properties.index') }}" class="livenza-action-button">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Volver al Listado</span>
            </a>
        </div>
    </div>

    <div class="livenza-admin-property-hero">
        <div class="livenza-admin-property-gallery">
            <div class="livenza-admin-property-gallery-main">
                @if($mainImage)
                    <img src="{{ asset('storage/' . $mainImage->image_path) }}" id="admin-property-main-image" alt="Imagen principal de {{ $property->title }}">
                @else
                    <div class="livenza-admin-property-gallery-empty">Sin imagen</div>
                @endif
            </div>

            @if($property->images->isNotEmpty())
                <div class="livenza-admin-property-thumbs">
                    <div class="livenza-admin-property-thumb-grid">
                        @foreach($property->images as $image)
                            <button
                                type="button"
                                class="livenza-admin-property-thumb {{ $image->id === optional($mainImage)->id ? 'is-active' : '' }}"
                                data-image-src="{{ asset('storage/' . $image->image_path) }}"
                                data-image-alt="{{ $property->title }}"
                                aria-label="Ver imagen {{ $loop->iteration }} de {{ $property->title }}"
                            >
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Miniatura de {{ $property->title }}">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <section class="livenza-admin-property-summary">
            <span class="livenza-admin-property-eyebrow">Ficha interna</span>
            <h2 class="livenza-admin-property-title">{{ $property->title }}</h2>
            <p class="livenza-admin-property-location">{{ $property->address }}, {{ $property->city }}, {{ $property->state }}</p>

            <div class="livenza-admin-property-price">
                <span>Precio solicitado</span>
                <strong>${{ number_format($property->price, 2, ',', '.') }}</strong>
            </div>

            <div class="livenza-admin-property-summary-description">
                <span>Descripción general</span>
                <p>{{ $property->description }}</p>
            </div>

            <div class="livenza-admin-property-badges">
                <span class="livenza-role-badge">{{ $property->operation_type === 'sale' ? 'Venta' : 'Alquiler' }}</span>
                <span class="livenza-status-badge {{ $property->property_status === 'available' ? 'is-active' : ($property->property_status === 'reserved' ? 'is-blocked' : 'is-inactive') }}">{{ $propertyStatusLabel }}</span>
            </div>

            <div class="livenza-admin-property-facts">
                <div class="livenza-admin-property-fact">
                    <span>Categoría</span>
                    <strong>{{ $property->category?->name ?: 'No definida' }}</strong>
                </div>
                <div class="livenza-admin-property-fact">
                    <span>Agente asignado</span>
                    <strong>{{ $property->user?->name ?: 'No asignado' }}</strong>
                </div>
                <div class="livenza-admin-property-fact">
                    <span>Habitaciones</span>
                    <strong>{{ $property->bedrooms }}</strong>
                </div>
                <div class="livenza-admin-property-fact">
                    <span>Baños</span>
                    <strong>{{ $property->bathrooms }}</strong>
                </div>
                <div class="livenza-admin-property-fact">
                    <span>Área</span>
                    <strong>{{ $property->area_sqm ? number_format($property->area_sqm, 0, ',', '.') . ' m²' : 'No especificada' }}</strong>
                </div>
                <div class="livenza-admin-property-fact">
                    <span>Código postal</span>
                    <strong>{{ $property->zip_code ?: 'No especificado' }}</strong>
                </div>
                                   
                <div class="livenza-admin-property-meta-item">
                        <span>Ciudad</span>
                        <strong>{{ $property->city }}</strong>
                    </div>
                    <div class="livenza-admin-property-meta-item">
                        <span>Estado</span>
                        <strong>{{ $property->state }}</strong>
                 </div>
            </div>

            <div class="livenza-admin-property-actions">
                @if($property->property_status === 'available')
                    <a href="{{ route('transactions.create', $property) }}" class="livenza-action-button">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Iniciar transacción</span>
                    </a>
                @else
                    <div class="livenza-admin-property-note">
                        <i class="fa-solid fa-lock"></i>
                        <p>No se puede generar una transacción mientras el estado comercial no sea disponible.</p>
                    </div>
                @endif
            </div>

            <section class="livenza-admin-property-meta is-embedded">
                <h3 class="livenza-admin-property-section-title">Datos operativos</h3>
                <div class="livenza-admin-property-meta-grid is-compact">
                    <div class="livenza-admin-property-meta-item">
                        <span>Publicado el</span>
                        <strong>{{ $property->created_at->format('d/m/Y') }}</strong>
                    </div>
                    <div class="livenza-admin-property-meta-item">
                        <span>Última actualización</span>
                        <strong>{{ $property->updated_at->diffForHumans() }}</strong>
                    </div>

                </div>
            </section>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mainImage = document.getElementById('admin-property-main-image');
        const thumbnails = Array.from(document.querySelectorAll('.livenza-admin-property-thumb'));

        if (!mainImage || thumbnails.length === 0) {
            return;
        }

        thumbnails.forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => {
                const nextSrc = thumbnail.getAttribute('data-image-src');
                const nextAlt = thumbnail.getAttribute('data-image-alt') || mainImage.alt;

                if (!nextSrc) {
                    return;
                }

                mainImage.src = nextSrc;
                mainImage.alt = nextAlt;

                thumbnails.forEach((item) => item.classList.remove('is-active'));
                thumbnail.classList.add('is-active');
            });
        });
    });
</script>
@endsection