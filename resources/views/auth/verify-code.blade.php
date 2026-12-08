@extends('auth.auth')

@section('title', 'Verificar Código')

@section('info-content')
    <div class="auth-verify-info">

    <h2>Verificación de seguridad</h2>
    <p class="info-subtitle">Hemos enviado un código a tu correo electrónico</p>
    
    <div class="verification-info">
        <div class="info-box" style="background: rgba(255,255,255,0.1); border-left: 4px solid var(--livenza-blue-light);">
            <i class="fa-solid fa-envelope-circle-check" style="color: var(--livenza-blue-light); font-size: 1.5rem;"></i>
            <div>
                <h4>Revisa tu bandeja de entrada</h4>
                <p>Enviamos un código de <strong>6 dígitos</strong> a:</p>
                <p style="font-weight: 600; word-break: break-all;">{{ $email }}</p>
            </div>
        </div>
        
        <div class="security-tips">
            <h4><i class="fa-solid fa-shield"></i> Consejos importantes:</h4>
            <ul>
                <li><i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i> El código expira en <strong>3 minutos</strong></li>
                <li><i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i> Nunca compartas este código con nadie</li>
                <li><i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i> Revisa la carpeta de spam si no lo ves</li>
            </ul>
        </div>
    </div>
    </div>
@endsection

@section('form-content')
    <h3>Verificar identidad</h3>
    <p class="auth-subtitle">Ingresa el código de 6 dígitos</p>
    <p class="auth-subtitle" style="margin-top: -1rem; margin-bottom: 1.5rem; font-size: 0.85rem;">
        Este código tiene una validez de 3 minutos.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        
        <div class="form-group">
            <label class="form-label">
                <i class="fa-solid fa-lock"></i>
                Código de 6 dígitos
            </label>
            <div class="input-icon-wrapper">
                <i class="fa-solid fa-key input-icon"></i>
                <input type="text" 
                       name="code" 
                       class="form-control auth-input @error('code') is-invalid @enderror token-input" 
                       value="{{ old('code') }}" 
                       required 
                       autofocus
                       maxlength="6"
                       pattern="[0-9]{6}"
                       inputmode="numeric"
                       placeholder="123456">
            </div>
            @error('code')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-livenza">
            <span>Validar código</span>
            <i class="fa-solid fa-check-circle"></i>
        </button>

        <div class="auth-footer">
            <a href="{{ route('password.request') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> ¿No recibiste el código? Reintentar
            </a>
        </div>
        
        <div class="auth-footer" style="margin-top: 0.5rem;">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Volver al login
            </a>
        </div>
    </form>

    <style>
        .token-input {
            text-align: center;
            font-size: 1.45rem !important;
            letter-spacing: 6px;
            font-weight: 600;
            font-family: monospace;
        }
    </style>
@endsection