@extends('layouts.admin')

@section('content')
<div class="livenza-profile-shell is-compact">
    <div class="livenza-profile-header">
        <div>
            <h1 class="livenza-profile-title">Mi Cuenta</h1>
            <p class="livenza-profile-subtitle">Información personal y detalles de acceso.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="livenza-action-button">
            <i class="fa-solid fa-user-pen"></i>
            <span>Editar Perfil</span>
        </a>
    </div>

    <div class="livenza-profile-card">
        <div class="livenza-profile-cover"></div>
        
        <div class="livenza-profile-body">
            <div class="livenza-profile-summary">
                <div class="livenza-profile-avatar">
                    @if ($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto de {{ $user->name }}">
                    @else
                        {{ substr($user->name, 0, 1) }}
                    @endif
                </div>
                <div class="livenza-profile-badges">
                    <span class="livenza-profile-badge {{ $user->status == 1 ? 'is-active' : ($user->status == 3 ? 'is-blocked' : 'is-inactive') }}">
                        {{ $user->status == 1 ? 'Activo' : ($user->status == 3 ? 'Bloqueado' : 'Inactivo') }}
                    </span>
                    <span class="livenza-profile-badge is-role">{{ $user->role ?? 'Agente' }}</span>
                </div>
            </div>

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
                            <p class="livenza-profile-label">Tipo de persona</p>
                            <p class="livenza-profile-value">{{ $user->id_type ? ucfirst($user->id_type) : 'No registrado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Número de documento</p>
                            <p class="livenza-profile-value">{{ $user->formatted_document ?: 'No registrado' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="livenza-profile-section-title">Seguridad y Actividad</h3>
                    <div class="livenza-profile-stack">
                        <div>
                            <p class="livenza-profile-label">Última actualización</p>
                            <p class="livenza-profile-value">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Miembro desde</p>
                            <p class="livenza-profile-value">{{ $user->created_at->format('d \d\e F, Y') }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Rol actual</p>
                            <p class="livenza-profile-value">{{ ucfirst($user->role ?? 'agent') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="livenza-profile-note">
        <div class="livenza-profile-note-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <p class="livenza-profile-note-title">Tu cuenta está protegida</p>
            <p class="livenza-profile-note-text">Para cambiar tu contraseña o correo, utiliza el botón de edición arriba a la derecha.</p>
        </div>
    </div>
</div>
@endsection