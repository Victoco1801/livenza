@extends('layouts.admin')

@section('content')
<div class="panel-form-card">
    <h1 class="panel-form-title">Editar Cliente: {{ $client->name }}</h1>
    <p class="panel-form-subtitle">Actualiza la información comercial del cliente sin salir del estilo visual de Livenza.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.update', $client) }}" method="POST">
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
                    <input type="text" name="name" value="{{ old('name', $client->name) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-envelope"></i>
                    Correo Electrónico
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-envelope panel-input-icon"></i>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-phone"></i>
                    Teléfono
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-phone panel-input-icon"></i>
                    <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-users"></i>
                    Tipo de Cliente
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-users panel-input-icon"></i>
                    <select name="client_type" class="panel-select">
                        <option value="buyer" {{ old('client_type', $client->client_type) === 'buyer' ? 'selected' : '' }}>Comprador</option>
                        <option value="tenant" {{ old('client_type', $client->client_type) === 'tenant' ? 'selected' : '' }}>Inquilino</option>
                        <option value="both" {{ old('client_type', $client->client_type) === 'both' ? 'selected' : '' }}>Ambos</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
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
                        <option value="venezolano" {{ old('id_type', $client->id_type) === 'venezolano' ? 'selected' : '' }}>Venezolano</option>
                        <option value="extranjero" {{ old('id_type', $client->id_type) === 'extranjero' ? 'selected' : '' }}>Extranjero</option>
                        <option value="pasaporte" {{ old('id_type', $client->id_type) === 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                        <option value="otros" {{ old('id_type', $client->id_type) === 'otros' ? 'selected' : '' }}>Otros</option>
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
                    <input type="text" name="id_number" value="{{ old('id_number', $client->id_number) }}" class="panel-input" placeholder="Ej: 30542925" required>
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-location-dot"></i>
                    Dirección
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-location-dot panel-input-icon"></i>
                    <input type="text" name="address" value="{{ old('address', $client->address) }}" class="panel-input" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-note-sticky"></i>
                    Notas Actualizadas
                </label>
                <textarea name="notes" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;">{{ old('notes', $client->notes) }}</textarea>
                <p class="panel-form-help">Deja aquí preferencias, seguimiento pendiente o contexto comercial relevante.</p>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('clients.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Actualizar Datos</button>
        </div>
    </form>
</div>
@endsection