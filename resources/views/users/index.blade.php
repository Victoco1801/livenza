@extends('layouts.admin')

@section('content')
<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Agentes y Administradores</h1>
        <p class="livenza-page-subtitle">Gestiona el acceso del equipo con el estilo visual de Livenza.</p>
    </div>
    <a href="{{ route('users.create') }}" class="livenza-action-button">
        <i class="fa-solid fa-user-plus"></i>
        <span>Nuevo Usuario</span>
    </a>
</div>

<div class="livenza-table-card">
    <div class="livenza-table-scroll">
    <table class="livenza-table livenza-users-table">
        <thead>
            <tr>
                <th class="livenza-col-name">Nombre</th>
                <th class="livenza-col-email">Correo Electrónico</th>
                <th class="livenza-col-role">Rol</th>
                <th class="livenza-col-status">Estado</th>
                <th class="livenza-col-actions">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="livenza-col-name">
                    <div class="livenza-client-primary">
                        <span class="livenza-user-name">{{ $user->name }}</span>
                        <span class="livenza-client-meta">{{ $user->formatted_document ?: 'Sin documento' }}</span>
                    </div>
                </td>
                <td class="livenza-col-email">
                    <span class="livenza-user-email">{{ $user->email }}</span>
                </td>
                <td class="livenza-col-role">
                    <span class="livenza-role-badge {{ $user->role === 'admin' ? 'is-admin' : '' }}">{{ $user->role }}</span>
                </td>
                <td class="livenza-col-status">
                    <span class="livenza-status-badge {{ $user->status == 1 ? 'is-active' : ($user->status == 3 ? 'is-blocked' : 'is-inactive') }}">
                        {{ $user->status == 1 ? 'Activo' : ($user->status == 3 ? 'Bloqueado' : 'Inactivo') }}
                    </span>
                </td>
                <td class="livenza-col-actions">
                    <div class="livenza-table-actions">
                    <a href="{{ route('users.show', $user) }}" class="livenza-status-action is-enable" title="Ver usuario" aria-label="Ver usuario">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                    <a href="{{ route('users.edit', $user) }}" class="livenza-text-action" title="Editar usuario" aria-label="Editar usuario">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    <form action="{{ route('users.status', $user) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="livenza-status-action {{ $user->status == 1 ? 'is-disable' : 'is-enable' }}" title="{{ $user->status == 1 ? 'Desactivar usuario' : 'Activar usuario' }}" aria-label="{{ $user->status == 1 ? 'Desactivar usuario' : 'Activar usuario' }}">
                            <i class="fa-solid {{ $user->status == 1 ? 'fa-user-slash' : 'fa-user-check' }}"></i>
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