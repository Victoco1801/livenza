@extends('layouts.admin')

@section('content')
<div class="panel-form-card">
    <h1 class="panel-form-title">Registrar Nuevo Cliente</h1>
    <p class="panel-form-subtitle">Crea una ficha completa de cliente con el mismo lenguaje visual de Livenza.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-user"></i>
                    Nombre Completo
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-user panel-input-icon"></i>
                    <input type="text" name="name" class="panel-input" value="{{ old('name') }}" placeholder="Ej: Jean Serrano" required>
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
                        <option value="venezolano" {{ old('id_type', 'venezolano') === 'venezolano' ? 'selected' : '' }}>Venezolano</option>
                        <option value="extranjero" {{ old('id_type') === 'extranjero' ? 'selected' : '' }}>Extranjero</option>
                        <option value="pasaporte" {{ old('id_type') === 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                        <option value="otros" {{ old('id_type') === 'otros' ? 'selected' : '' }}>Otros</option>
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
                    <input type="text" name="id_number" class="panel-input" value="{{ old('id_number') }}" placeholder="Ej: 30542925" required>
                </div>
            </div>


            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-envelope"></i>
                    Correo Electrónico
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-envelope panel-input-icon"></i>
                    <input type="email" name="email" class="panel-input" value="{{ old('email') }}" placeholder="correo@livenza.com">
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-phone"></i>
                    Teléfono
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-phone panel-input-icon"></i>
                    <input type="text" name="phone" class="panel-input" value="{{ old('phone') }}" placeholder="Ej: 0412 123 12 34" required>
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
                        <option value="buyer" {{ old('client_type', 'buyer') === 'buyer' ? 'selected' : '' }}>Comprador</option>
                        <option value="tenant" {{ old('client_type') === 'tenant' ? 'selected' : '' }}>Inquilino</option>
                        <option value="both" {{ old('client_type') === 'both' ? 'selected' : '' }}>Ambos</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>



            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-location-dot"></i>
                    Dirección
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-location-dot panel-input-icon"></i>
                    <input type="text" name="address" class="panel-input" value="{{ old('address') }}" placeholder="Opcional">
                </div>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-note-sticky"></i>
                    Notas o Requerimientos
                </label>
                <textarea name="notes" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;">{{ old('notes') }}</textarea>
                <p class="panel-form-help">Puedes registrar intereses, zonas preferidas o cualquier dato útil para seguimiento comercial.</p>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('clients.index') }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Guardar Cliente</button>
        </div>
    </form>
</div>
@endsection