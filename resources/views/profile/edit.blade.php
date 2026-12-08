@extends('layouts.admin')

@section('content')
@php($canEditIdentity = $user->role === 'admin')
<div class="livenza-profile-shell is-compact">
    <div class="livenza-profile-header">
        <div>
            <h1 class="livenza-profile-title">Editar Perfil</h1>
            <p class="livenza-profile-subtitle">Actualiza tu correo electrónico, contraseña, teléfono y foto de perfil.</p>
        </div>
        <a href="{{ route('profile.show') }}" class="livenza-action-button">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Volver a Mi Cuenta</span>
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

            @if ($errors->any())
                <div class="panel-error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="panel-form-grid">
                <div class="panel-form-group panel-form-group-full">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-user"></i>
                        Nombre Completo
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-user panel-input-icon"></i>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="panel-input" required placeholder="Nombre y apellidos">
                    </div>
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-envelope"></i>
                        Correo Electrónico
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-envelope panel-input-icon"></i>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="panel-input" required placeholder="correo@livenza.com">
                    </div>
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-phone"></i>
                        Teléfono
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-phone panel-input-icon"></i>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="panel-input" placeholder="0412 123 4567">
                    </div>
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-id-card"></i>
                        Tipo de Persona
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-id-card panel-input-icon"></i>
                        <select name="id_type" class="panel-select" {{ $canEditIdentity ? '' : 'disabled' }}>
                            <option value="venezolano" {{ old('id_type', $user->id_type) == 'venezolano' ? 'selected' : '' }}>Venezolano</option>
                            <option value="extranjero" {{ old('id_type', $user->id_type) == 'extranjero' ? 'selected' : '' }}>Extranjero</option>
                            <option value="pasaporte" {{ old('id_type', $user->id_type) == 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            <option value="otros" {{ old('id_type', $user->id_type) == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                        <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                    </div>
                    @unless($canEditIdentity)
                        <p class="panel-form-help">Solo un administrador puede modificar este dato.</p>
                    @endunless
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-address-card"></i>
                        Número de Documento
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-address-card panel-input-icon"></i>
                        <input type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}" class="panel-input" placeholder="Documento o referencia" {{ $canEditIdentity ? '' : 'readonly' }}>
                    </div>
                    @unless($canEditIdentity)
                        <p class="panel-form-help">Solo un administrador puede modificar este dato.</p>
                    @endunless
                </div>

                <div class="panel-form-group panel-form-group-full">
                    <p class="panel-form-help">Cambiar contraseña: deja estos campos en blanco si deseas mantener la actual.</p>
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-lock"></i>
                        Nueva Contraseña
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-lock panel-input-icon"></i>
                        <input type="password" name="password" class="panel-input" placeholder="Minimo 8 caracteres">
                    </div>
                </div>

                <div class="panel-form-group">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-lock"></i>
                        Confirmar Contraseña
                    </label>
                    <div class="panel-input-wrapper">
                        <i class="fa-solid fa-lock panel-input-icon"></i>
                        <input type="password" name="password_confirmation" class="panel-input" placeholder="Repite la nueva contraseña">
                    </div>
                </div>

                <div class="panel-form-group panel-form-group-full">
                    <label class="panel-form-label">
                        <i class="fa-solid fa-camera"></i>
                        Foto de Perfil
                    </label>
                    @if ($user->photo)
                        <div class="panel-form-preview">
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto actual de {{ $user->name }}">
                            <p class="panel-form-help">Esta es tu imagen actual. Puedes reemplazarla subiendo una nueva.</p>
                        </div>
                    @endif
                    <input type="file" name="photo" class="panel-file-input" accept="image/png,image/jpeg,image/jpg">
                    <p class="panel-form-help">Formatos permitidos: JPG y PNG.</p>
                </div>
            </div>

            <div class="panel-form-actions">
                <a href="{{ route('profile.show') }}" class="action-cancel">Cancelar</a>
                <button type="submit" class="action-submit">Guardar Cambios</button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection