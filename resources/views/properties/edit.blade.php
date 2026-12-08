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

<div class="panel-form-card" style="max-width: 72rem;">
    <h1 class="panel-form-title">Editar Propiedad: {{ $property->title }}</h1>
    <p class="panel-form-subtitle">Actualiza la ficha comercial del inmueble con la interfaz visual de Livenza.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        <div class="panel-form-group panel-form-group-full livenza-property-gallery-panel">
            <label class="panel-form-label">
                <i class="fa-solid fa-images"></i>
                Galería Actual
            </label>
            <div class="livenza-property-gallery-grid">
                @forelse($property->images as $img)
                    <div class="livenza-property-gallery-card">
                        <div class="livenza-property-gallery-media">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="livenza-property-gallery-image" alt="Imagen de {{ $property->title }}">
                            @if($img->is_main)
                                <span class="livenza-property-gallery-badge">Principal</span>
                            @endif
                        </div>

                        <div class="livenza-property-gallery-actions">
                            @if(! $img->is_main)
                                <form action="{{ route('properties.images.main', [$property, $img]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="livenza-property-gallery-action is-primary">
                                        <i class="fa-solid fa-star"></i>
                                        <span>Hacer principal</span>
                                    </button>
                                </form>
                            @else
                                <div class="livenza-property-gallery-action is-current" aria-label="Imagen principal actual">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Imagen principal</span>
                                </div>
                            @endif

                            <form action="{{ route('properties.images.destroy', [$property, $img]) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar imagen" data-confirm-text="Se eliminará esta imagen de la galería. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar imagen">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="livenza-property-gallery-action is-danger">
                                    <i class="fa-solid fa-trash"></i>
                                    <span>Eliminar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="livenza-property-gallery-empty">
                        <p>Esta propiedad todavía no tiene imágenes registradas.</p>
                    </div>
                @endforelse
            </div>
            <p class="panel-form-help">La galería se administra por separado para que puedas eliminar imágenes o marcar una principal sin afectar el resto del formulario.</p>
        </div>

    <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-building"></i>
                    Título del Anuncio
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-building panel-input-icon"></i>
                    <input type="text" name="title" value="{{ old('title', $property->title) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-layer-group"></i>
                    Categoría
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-layer-group panel-input-icon"></i>
                    <select name="category_id" class="panel-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) old('category_id', $property->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-dollar-sign"></i>
                    Precio ($)
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-dollar-sign panel-input-icon"></i>
                    <input type="number" name="price" step="0.01" value="{{ old('price', $property->price) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-tags"></i>
                    Tipo de Operación
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-tags panel-input-icon"></i>
                    <select name="operation_type" class="panel-select">
                        <option value="sale" {{ old('operation_type', $property->operation_type) === 'sale' ? 'selected' : '' }}>Venta</option>
                        <option value="rent" {{ old('operation_type', $property->operation_type) === 'rent' ? 'selected' : '' }}>Alquiler</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-circle-check"></i>
                    Estado Comercial
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-circle-check panel-input-icon"></i>
                    <select name="property_status" class="panel-select">
                        <option value="available" {{ old('property_status', $property->property_status) === 'available' ? 'selected' : '' }}>Disponible</option>
                        <option value="reserved" {{ old('property_status', $property->property_status) === 'reserved' ? 'selected' : '' }}>Reservado</option>
                        <option value="sold" {{ old('property_status', $property->property_status) === 'sold' ? 'selected' : '' }}>Vendido</option>
                        <option value="rented" {{ old('property_status', $property->property_status) === 'rented' ? 'selected' : '' }}>Alquilado</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-location-dot"></i>
                    Dirección
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-location-dot panel-input-icon"></i>
                    <input type="text" name="address" value="{{ old('address', $property->address) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-city"></i>
                    Ciudad
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-city panel-input-icon"></i>
                    <input type="text" name="city" value="{{ old('city', $property->city) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-map"></i>
                    Estado
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-map panel-input-icon"></i>
                    <select name="state" class="panel-select" required>
                        <option value="" disabled {{ old('state', $property->state) ? '' : 'selected' }}>Selecciona un estado</option>
                        @foreach($venezuelanStates as $venezuelanState)
                            <option value="{{ $venezuelanState }}" {{ old('state', $property->state) === $venezuelanState ? 'selected' : '' }}>{{ $venezuelanState }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-mailbox"></i>
                    Código Postal
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-mailbox panel-input-icon"></i>
                    <input type="text" name="zip_code" value="{{ old('zip_code', $property->zip_code) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-bed"></i>
                    Habitaciones
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-bed panel-input-icon"></i>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" class="panel-input" min="0">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-bath"></i>
                    Baños
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-bath panel-input-icon"></i>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" class="panel-input" min="0">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-ruler-combined"></i>
                    Área (m²)
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-ruler-combined panel-input-icon"></i>
                    <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm', $property->area_sqm) }}" class="panel-input" min="0">
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-align-left"></i>
                    Descripción Detallada
                </label>
                <textarea name="description" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;" required>{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-images"></i>
                    Añadir nuevas imágenes
                </label>
                <input type="file" name="images[]" multiple class="panel-file-input" accept="image/png,image/jpeg,image/jpg,image/webp">
                <p class="panel-form-help">Las nuevas imágenes se añadirán a la galería actual.</p>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-star"></i>
                    Visibilidad destacada
                </label>
                <label class="livenza-inline-toggle">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $property->featured) ? 'checked' : '' }}>
                    <span>Marcar esta propiedad como destacada</span>
                </label>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    Latitud
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-location-crosshairs panel-input-icon"></i>
                    <input type="number" step="0.00000001" name="latitude" value="{{ old('latitude', $property->latitude) }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-compass"></i>
                    Longitud
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-compass panel-input-icon"></i>
                    <input type="number" step="0.00000001" name="longitude" value="{{ old('longitude', $property->longitude) }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('properties.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Actualizar Propiedad</button>
        </div>
    </form>
</div>
@endsection