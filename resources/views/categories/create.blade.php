@extends('layouts.admin')

@section('content')
<div class="panel-form-card">
    <h1 class="panel-form-title">Nueva Categoría</h1>
    <p class="panel-form-subtitle">Crea una categoría para organizar mejor el inventario inmobiliario de Livenza.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-layer-group"></i>
                    Nombre de la Categoría
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-layer-group panel-input-icon"></i>
                    <input type="text" name="name" class="panel-input" value="{{ old('name') }}" placeholder="Ej: Apartamento Lux" required>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-align-left"></i>
                    Descripción
                </label>
                <textarea name="description" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;">{{ old('description') }}</textarea>
                <p class="panel-form-help">Campo opcional. Puedes describir el tipo de inmueble o sus características generales.</p>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('categories.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Guardar Categoría</button>
        </div>
    </form>
</div>
@endsection