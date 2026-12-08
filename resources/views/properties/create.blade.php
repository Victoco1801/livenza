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

<div class="panel-form-card">
    <h1 class="panel-form-title">Publicar Propiedad</h1>
    <p class="panel-form-subtitle">Registra una nueva propiedad en el portafolio de Livenza con toda la información comercial necesaria.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-building"></i>
                    Título
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-building panel-input-icon"></i>
                    <input type="text" name="title" value="{{ old('title') }}" class="panel-input" placeholder="Ej: Penthouse con vista al mar" required>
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
                            <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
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
                    <input type="number" name="price" step="0.01" value="{{ old('price') }}" class="panel-input" placeholder="0.00" required>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-location-dot"></i>
                    Dirección Exacta
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-location-dot panel-input-icon"></i>
                    <input type="text" name="address" value="{{ old('address') }}" class="panel-input" placeholder="Av., calle, sector, referencia" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-city"></i>
                    Ciudad
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-city panel-input-icon"></i>
                    <input type="text" name="city" value="{{ old('city') }}" class="panel-input" required>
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
                        <option value="" disabled {{ old('state') ? '' : 'selected' }}>Selecciona un estado</option>
                        @foreach($venezuelanStates as $venezuelanState)
                            <option value="{{ $venezuelanState }}" {{ old('state') === $venezuelanState ? 'selected' : '' }}>{{ $venezuelanState }}</option>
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
                    <input type="text" name="zip_code" value="{{ old('zip_code') }}" class="panel-input" required>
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
                        <option value="sale" {{ old('operation_type', 'sale') === 'sale' ? 'selected' : '' }}>Venta</option>
                        <option value="rent" {{ old('operation_type') === 'rent' ? 'selected' : '' }}>Alquiler</option>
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
                    <select name="property_status" class="panel-select" required>
                        <option value="available" {{ old('property_status', 'available') === 'available' ? 'selected' : '' }}>Disponible</option>
                        <option value="reserved" {{ old('property_status') === 'reserved' ? 'selected' : '' }}>Reservado</option>
                        <option value="sold" {{ old('property_status') === 'sold' ? 'selected' : '' }}>Vendido</option>
                        <option value="rented" {{ old('property_status') === 'rented' ? 'selected' : '' }}>Alquilado</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-align-left"></i>
                    Descripción
                </label>
                <textarea name="description" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;" required>{{ old('description') }}</textarea>
            </div>
            
            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-bed"></i>
                    Habitaciones
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-bed panel-input-icon"></i>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', 0) }}" class="panel-input" min="0">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-bath"></i>
                    Baños
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-bath panel-input-icon"></i>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', 0) }}" class="panel-input" min="0">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-ruler-combined"></i>
                    Área (m²)
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-ruler-combined panel-input-icon"></i>
                    <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm') }}" class="panel-input" min="0" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-star"></i>
                    Visibilidad destacada
                </label>
                <label class="livenza-inline-toggle">
                    <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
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
                    <input type="number" step="0.00000001" name="latitude" value="{{ old('latitude') }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-compass"></i>
                    Longitud
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-compass panel-input-icon"></i>
                    <input type="number" step="0.00000001" name="longitude" value="{{ old('longitude') }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-image"></i>
                    Fotos de la Propiedad
                </label>
                <input type="file" name="images[]" multiple class="panel-file-input" accept="image/png,image/jpeg,image/jpg">
                <p class="panel-form-help">Puedes cargar varias imágenes. La primera se utilizará como imagen principal.</p>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('properties.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Guardar Propiedad</button>
        </div>
    </form>
</div>
@endsection