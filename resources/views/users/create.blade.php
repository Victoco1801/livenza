@extends('layouts.admin')

@section('content')
<div class="panel-form-card">
    <h1 class="panel-form-title">Registrar Nuevo Usuario</h1>
    <p class="panel-form-subtitle">Completa los datos iniciales con el mismo lenguaje visual del acceso principal.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-user"></i>
                    Nombre Completo
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-user panel-input-icon"></i>
                    <input type="text" name="name" value="{{ old('name') }}" class="panel-input" required placeholder="Nombre y apellidos">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-envelope"></i>
                    Correo Electrónico
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-envelope panel-input-icon"></i>
                    <input type="email" name="email" value="{{ old('email') }}" class="panel-input" required placeholder="correo@livenza.com">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-phone"></i>
                    Teléfono
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-phone panel-input-icon"></i>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="panel-input" placeholder="0412 123 4567">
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
                    <option value="venezolano" {{ old('id_type', 'venezolano') == 'venezolano' ? 'selected' : '' }}>Venezolano</option>
                    <option value="extranjero" {{ old('id_type') == 'extranjero' ? 'selected' : '' }}>Extranjero</option>
                    <option value="pasaporte" {{ old('id_type') == 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                    <option value="otros" {{ old('id_type') == 'otros' ? 'selected' : '' }}>Otros</option>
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
                    <input type="text" name="id_number" value="{{ old('id_number') }}" class="panel-input" placeholder="Documento o referencia">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-lock"></i>
                    Contraseña Inicial
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-lock panel-input-icon"></i>
                    <input type="password" name="password" class="panel-input" required placeholder="Minimo 8 caracteres">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-lock"></i>
                    Confirmar Contraseña
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-lock panel-input-icon"></i>
                    <input type="password" name="password_confirmation" class="panel-input" required placeholder="Repite la contraseña">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-user-shield"></i>
                    Rol en la App
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-user-shield panel-input-icon"></i>
                    <select name="role" class="panel-select">
                    <option value="agent" {{ old('role', 'agent') == 'agent' ? 'selected' : '' }}>Agente Inmobiliario</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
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
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Inactivo</option>
                    <option value="3" {{ old('status') == '3' ? 'selected' : '' }}>Bloqueado</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-camera"></i>
                    Foto de Perfil
                </label>
                <input type="file" name="photo" class="panel-file-input" accept="image/png,image/jpeg,image/jpg">
                <p class="panel-form-help">Formatos permitidos: JPG y PNG. La imagen se usará como foto de perfil del usuario.</p>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('users.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Guardar Usuario</button>
        </div>
    </form>
</div>
@endsection