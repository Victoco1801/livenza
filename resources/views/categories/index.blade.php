@extends('layouts.admin')

@section('content')
<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Categorías de Inmuebles</h1>
        <p class="livenza-page-subtitle">Organiza el portafolio por tipo de inmueble con el estilo visual de Livenza.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="livenza-action-button">
        <i class="fa-solid fa-layer-group"></i>
        <span>Nueva Categoría</span>
    </a>
</div>

<div class="livenza-table-card">
    <div class="livenza-table-scroll">
    <table class="livenza-table livenza-categories-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td><span class="livenza-id-badge">#{{ $loop->iteration }}</span></td>
                <td><span class="livenza-category-name">{{ $category->name }}</span></td>
                <td><span class="livenza-category-description">{{ $category->description ?: 'Sin descripción' }}</span></td>
            
                <td>
                    <span class="livenza-status-badge {{ $category->status == 1 ? 'is-active' : 'is-inactive' }}">
                        {{ $category->status == 1 ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>

                <td>
                    <div class="livenza-table-actions">
                    <form action="{{ route('categories.status', $category) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="livenza-status-action {{ $category->status == 1 ? 'is-disable' : 'is-enable' }}" title="{{ $category->status == 1 ? 'Inactivar categoría' : 'Activar categoría' }}" aria-label="{{ $category->status == 1 ? 'Inactivar categoría' : 'Activar categoría' }}">
                            <i class="fa-solid {{ $category->status == 1 ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                        </button>
                    </form>

                    <a href="{{ route('categories.edit', $category) }}" class="livenza-text-action" title="Editar categoría" aria-label="Editar categoría">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    <form action="{{ route('categories.destroy', $category) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar categoría" data-confirm-text="Se eliminará la categoría {{ $category->name }}. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar categoría">
                        @csrf @method('DELETE')
                        <button class="livenza-delete-action" type="submit" title="Eliminar categoría" aria-label="Eliminar categoría">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                    </div>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection