@extends('layouts.admin')

@section('content')
<div class="livenza-profile-shell is-compact">
    <div class="livenza-profile-header">
        <div>
            <h1 class="livenza-profile-title">{{ $user->name }}</h1>
            <p class="livenza-profile-subtitle">Detalle completo del usuario dentro del panel administrativo.</p>
        </div>
        <div class="livenza-table-actions">
            <a href="{{ route('users.edit', $user) }}" class="livenza-text-action" title="Editar usuario" aria-label="Editar usuario">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <a href="{{ route('users.index') }}" class="livenza-action-button">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Volver al Listado</span>
            </a>
        </div>
    </div>

    <div class="livenza-profile-card">
        <div class="livenza-profile-cover"></div>

        <div class="livenza-profile-body">
            <div class="livenza-profile-summary">
                <div class="livenza-profile-avatar">
                    @if ($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto de {{ $user->name }}">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div class="livenza-profile-badges">
                    <span class="livenza-profile-badge {{ $user->status == 1 ? 'is-active' : ($user->status == 3 ? 'is-blocked' : 'is-inactive') }}">
                        {{ $user->status == 1 ? 'Activo' : ($user->status == 3 ? 'Bloqueado' : 'Inactivo') }}
                    </span>
                    <span class="livenza-profile-badge is-role">{{ ucfirst($user->role) }}</span>
                </div>
            </div>

            <div class="livenza-property-metrics">
                <article class="livenza-status-card available">
                    <span>Propiedades</span>
                    <strong>{{ $user->properties_count }}</strong>
                </article>
                <article class="livenza-status-card reserved">
                    <span>Clientes</span>
                    <strong>{{ $user->clients_count }}</strong>
                </article>
                <article class="livenza-status-card rented">
                    <span>Categorías</span>
                    <strong>{{ $user->categories_count }}</strong>
                </article>
                <article class="livenza-status-card sold">
                    <span>Transacciones</span>
                    <strong>{{ $transactionCount }}</strong>
                </article>
            </div>
<br>
            <div class="livenza-profile-grid">
                <div>
                    <h3 class="livenza-profile-section-title">Datos Personales</h3>
                    <div class="livenza-profile-stack">
                        <div>
                            <p class="livenza-profile-label">Nombre completo</p>
                            <p class="livenza-profile-value">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Correo electrónico</p>
                            <p class="livenza-profile-value">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Teléfono</p>
                            <p class="livenza-profile-value">{{ $user->phone ?: 'No registrado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Documento</p>
                            <p class="livenza-profile-value">{{ $user->formatted_document ?: 'No registrado' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="livenza-profile-section-title">Cuenta y Actividad</h3>
                    <div class="livenza-profile-stack">
                        <div>
                            <p class="livenza-profile-label">Rol actual</p>
                            <p class="livenza-profile-value">{{ ucfirst($user->role) }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Estado</p>
                            <p class="livenza-profile-value">{{ $user->status == 1 ? 'Activo' : ($user->status == 3 ? 'Bloqueado' : 'Inactivo') }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Miembro desde</p>
                            <p class="livenza-profile-value">{{ $user->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Última actualización</p>
                            <p class="livenza-profile-value">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection