@extends('layouts.admin')

@section('content')
<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Directorio de Clientes</h1>
        <p class="livenza-page-subtitle">Gestiona compradores e inquilinos con la experiencia visual de Livenza.</p>
    </div>
    <a href="{{ route('clients.create') }}" class="livenza-action-button">
        <i class="fa-solid fa-user-plus"></i>
        <span>Nuevo Cliente</span>
    </a>
</div>

<div class="livenza-table-card">
    <div class="livenza-table-scroll">
    <table class="livenza-table livenza-clients-table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Contacto</th>
                <th>Dirección</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
            <tr>
                <td>
                    <div class="livenza-client-primary">
                        <span class="livenza-client-name">{{ $client->name }}</span>
                        <span class="livenza-client-meta">{{ $client->formatted_document ?: 'Sin documento registrado' }}</span>
                    </div>
                </td>
                <td>
                    <span class="livenza-role-badge {{ $client->client_type === 'both' ? 'is-admin' : '' }}">
                        {{ $client->client_type === 'buyer' ? 'Comprador' : ($client->client_type === 'tenant' ? 'Inquilino' : 'Ambos') }}
                    </span>
                </td>
                <td>
                    <div class="livenza-client-primary">
                        <span class="livenza-client-contact">{{ $client->phone }}</span>
                        <span class="livenza-client-meta">{{ $client->email ?: 'Sin correo registrado' }}</span>
                    </div>
                </td>
                <td>
                    <span class="livenza-category-description">{{ $client->address ?: 'Sin dirección registrada' }}</span>
                </td>
                <td>
                    <div class="livenza-table-actions">
                        <a href="{{ route('clients.show', $client) }}" class="livenza-status-action is-enable" title="Ver cliente" aria-label="Ver cliente">
                            <i class="fa-solid fa-eye"></i>
                        </a>

                        <a href="{{ route('clients.edit', $client) }}" class="livenza-text-action" title="Editar cliente" aria-label="Editar cliente">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('clients.destroy', $client) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar cliente" data-confirm-text="Se eliminará el cliente {{ $client->name }}. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar cliente">
                            @csrf @method('DELETE')
                            <button class="livenza-delete-action" type="submit" title="Eliminar cliente" aria-label="Eliminar cliente">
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