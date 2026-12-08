@extends('layouts.admin')

@section('content')
<div class="panel-form-card">
    <h1 class="panel-form-title">Editar Usuario: {{ $user->name }}</h1>
    <p class="panel-form-subtitle">Actualiza la información del perfil con el mismo estilo visual del login.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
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
                    <select name="id_type" class="panel-select">
                    <option value="venezolano" {{ old('id_type', $user->id_type) == 'venezolano' ? 'selected' : '' }}>Venezolano</option>
                    <option value="extranjero" {{ old('id_type', $user->id_type) == 'extranjero' ? 'selected' : '' }}>Extranjero</option>
                    <option value="pasaporte" {{ old('id_type', $user->id_type) == 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                    <option value="otros" {{ old('id_type', $user->id_type) == 'otros' ? 'selected' : '' }}>Otros</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-address-card"></i>
                    Número de Documento
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-address-card panel-input-icon"></i>
                    <input type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}" class="panel-input" placeholder="Documento o referencia">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-lock"></i>
                    Nueva Contraseña
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-lock panel-input-icon"></i>
                    <input type="password" name="password" class="panel-input" placeholder="Solo si deseas reemplazarla">
                </div>
                <p class="panel-form-help">Déjalo en blanco si no deseas cambiarla.</p>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-lock"></i>
                    Confirmar Nueva Contraseña
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-lock panel-input-icon"></i>
                    <input type="password" name="password_confirmation" class="panel-input" placeholder="Repite la nueva contraseña">
                </div>
                <p class="panel-form-help">Solo completa este campo si vas a cambiar la contraseña.</p>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-user-shield"></i>
                    Rol
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-user-shield panel-input-icon"></i>
                    <select name="role" class="panel-select">
                    <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>Agente</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-toggle-on"></i>
                    Estado
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-circle-check panel-input-icon"></i>
                    <select name="status" class="panel-select">
                    <option value="1" {{ (string) old('status', $user->status) === '1' ? 'selected' : '' }}>Activo</option>
                    <option value="2" {{ (string) old('status', $user->status) === '2' ? 'selected' : '' }}>Inactivo</option>
                    <option value="3" {{ (string) old('status', $user->status) === '3' ? 'selected' : '' }}>Bloqueado</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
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
                        <p class="panel-form-help">Esta es la imagen actualmente asociada al usuario.</p>
                    </div>
                @endif
                <input type="file" name="photo" class="panel-file-input" accept="image/png,image/jpeg,image/jpg">
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('users.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Actualizar Datos</button>
        </div>
    </form>
</div>
@endsection