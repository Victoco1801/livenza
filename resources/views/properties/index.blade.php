@extends('layouts.admin')

@section('content')
@php
    $venezuelanStates = [
        'Amazonas', 'Anzoátegui', 'Apure', 'Aragua', 'Barinas', 'Bolívar', 'Carabobo',
        'Cojedes', 'Delta Amacuro', 'Distrito Capital', 'Falcón', 'Guárico', 'La Guaira',
        'Lara', 'Mérida', 'Miranda', 'Monagas', 'Nueva Esparta', 'Portuguesa', 'Sucre',
        'Táchira', 'Trujillo', 'Yaracuy', 'Zulia',
    ];
@endphp

<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Catálogo de Propiedades</h1>
        <p class="livenza-page-subtitle">Gestiona y visualiza el inventario inmobiliario con el lenguaje visual de Livenza.</p>
    </div>
    <a href="{{ route('properties.create') }}" class="livenza-action-button">
        <i class="fa-solid fa-house-circle-check"></i>
        <span>Publicar Propiedad</span>
    </a>
</div>

<form action="{{ route('properties.index') }}" method="GET" class="livenza-property-filters">
    <div class="livenza-property-filters__grid">
        <div class="livenza-property-filters__field">
            <label class="panel-form-label" for="filter-state">
                <i class="fa-solid fa-map"></i>
                Estado
            </label>
            <div class="panel-input-wrapper">
                <i class="fa-solid fa-map panel-input-icon"></i>
                <select name="state" id="filter-state" class="panel-select" onchange="this.form.requestSubmit()">
                    <option value="">Todos los estados</option>
                    @foreach($venezuelanStates as $venezuelanState)
                        <option value="{{ $venezuelanState }}" {{ ($filters['state'] ?? '') === $venezuelanState ? 'selected' : '' }}>{{ $venezuelanState }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
            </div>
        </div>

        <div class="livenza-property-filters__field">
            <label class="panel-form-label" for="filter-status">
                <i class="fa-solid fa-circle-check"></i>
                Disponibilidad
            </label>
            <div class="panel-input-wrapper">
                <i class="fa-solid fa-circle-check panel-input-icon"></i>
                <select name="property_status" id="filter-status" class="panel-select" onchange="this.form.requestSubmit()">
                    <option value="">Todas las disponibilidades</option>
                    <option value="available" {{ ($filters['property_status'] ?? '') === 'available' ? 'selected' : '' }}>Disponible</option>
                    <option value="reserved" {{ ($filters['property_status'] ?? '') === 'reserved' ? 'selected' : '' }}>Reservado</option>
                    <option value="sold" {{ ($filters['property_status'] ?? '') === 'sold' ? 'selected' : '' }}>Vendido</option>
                    <option value="rented" {{ ($filters['property_status'] ?? '') === 'rented' ? 'selected' : '' }}>Alquilado</option>
                </select>
                <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
            </div>
        </div>

        <div class="livenza-property-filters__field">
            <label class="panel-form-label" for="filter-operation">
                <i class="fa-solid fa-tags"></i>
                Tipo
            </label>
            <div class="panel-input-wrapper">
                <i class="fa-solid fa-tags panel-input-icon"></i>
                <select name="operation_type" id="filter-operation" class="panel-select" onchange="this.form.requestSubmit()">
                    <option value="">Todos los tipos</option>
                    <option value="sale" {{ ($filters['operation_type'] ?? '') === 'sale' ? 'selected' : '' }}>Venta</option>
                    <option value="rent" {{ ($filters['operation_type'] ?? '') === 'rent' ? 'selected' : '' }}>Alquiler</option>
                </select>
                <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
            </div>
        </div>
    </div>

    <div class="livenza-property-filters__actions">
        <p class="livenza-property-filters__summary">{{ $properties->count() }} {{ $properties->count() === 1 ? 'propiedad encontrada' : 'propiedades encontradas' }}</p>
    </div>
</form>

<div class="livenza-property-grid">
    @forelse($properties as $property)
        @php($propertyStatusLabel = $property->property_status === 'available' ? 'Disponible' : ($property->property_status === 'reserved' ? 'Reservado' : ($property->property_status === 'sold' ? 'Vendido' : 'Alquilado')))
        <article class="livenza-property-card">
            
            <a href="{{ route('properties.show', $property) }}" class="livenza-property-card__media">
                @if($property->mainImage)
                    <img src="{{ asset('storage/' . $property->mainImage->image_path) }}" alt="{{ $property->title }}" class="livenza-property-card__image">
                @else
                    <div class="livenza-property-card__image is-empty">
                        <span>Sin imagen</span>
                    </div>
                @endif
                
                <div class="livenza-property-card__badges left">
                    <span class="livenza-role-badge {{ $property->operation_type == 'sale' ? '' : 'is-admin' }}">
                        {{ $property->operation_type == 'sale' ? 'Venta' : 'Alquiler' }}
                    </span>
                </div>

                <div class="livenza-property-card__badges right">
                    <span class="livenza-status-badge {{ $property->property_status === 'available' ? 'is-active' : ($property->property_status === 'reserved' ? 'is-blocked' : 'is-inactive') }}">
                        {{ $propertyStatusLabel }}
                    </span>
                </div>
            </a>

            <div class="livenza-property-card__body">
                <div class="livenza-property-card__heading">
                    <a href="{{ route('properties.show', $property) }}" class="livenza-property-card__title-link">
                        <h2 class="livenza-property-card__title" title="{{ $property->title }}">
                            {{ $property->title }}
                        </h2>
                    </a>
                </div>

                <p class="livenza-property-card__location">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $property->city }}, {{ $property->state }}
                </p>

                <div class="livenza-property-card__stats">
                    <div class="livenza-property-stat">
                        <p>{{ $property->bedrooms }}</p>
                        <span>Hab</span>
                    </div>
                    <div class="livenza-property-stat has-divider">
                        <p>{{ $property->bathrooms }}</p>
                        <span>Baños</span>
                    </div>
                    <div class="livenza-property-stat">
                        <p>{{ round($property->area_sqm ?? 0) }}</p>
                        <span>m²</span>
                    </div>
                </div>

                <div class="livenza-property-card__footer">
                    <div class="livenza-property-card__meta-row">
                        <div>
                            <p class="livenza-property-card__meta-label">Precio</p>
                            <span class="livenza-property-card__price">
                                ${{ number_format($property->price, 0) }}
                            </span>
                        </div>
                        <div class="livenza-property-card__agent">
                            <p class="livenza-property-card__meta-label">Agente</p>
                            <p>
                                {{ $property->user ? explode(' ', $property->user->name)[0] : 'Sistema' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="livenza-property-card__actions">
                        <div class="livenza-table-actions">
                            <a href="{{ route('properties.show', $property) }}" class="livenza-status-action is-enable" title="Ver propiedad" aria-label="Ver propiedad">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            <a href="{{ route('properties.edit', $property) }}" class="livenza-text-action" title="Editar propiedad" aria-label="Editar propiedad">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <form action="{{ route('properties.destroy', $property) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar propiedad" data-confirm-text="Se eliminará la propiedad {{ $property->title }}. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar propiedad">
                                @csrf @method('DELETE')
                                <button class="livenza-delete-action" type="submit" title="Eliminar propiedad" aria-label="Eliminar propiedad">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            
                            <form action="{{ route('properties.status', $property) }}" method="POST" class="livenza-property-status-form">
                                @csrf 
                                @method('PATCH')
                                <button type="submit" class="livenza-property-status-toggle {{ $property->status == 1 ? 'is-active' : 'is-inactive' }}" title="{{ $property->status == 1 ? 'Desactivar' : 'Activar' }}" aria-label="{{ $property->status == 1 ? 'Desactivar' : 'Activar' }}">
                                    <span class="livenza-property-status-toggle__thumb {{ $property->status == 1 ? 'is-active' : 'is-inactive' }}"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="livenza-property-empty-state">
            <p>No hay propiedades registradas aún.</p>
            <a href="{{ route('properties.create') }}">Comienza agregando una ahora</a>
        </div>
    @endforelse
</div>
@endsection