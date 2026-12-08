@extends('auth.auth')

@section('title', 'Recuperar Contraseña')

@section('info-content')
    <div class="auth-recovery-info">
    <h1>¿Olvidaste tu contraseña?</h1>
    <p class="info-subtitle">No te preocupes, te ayudamos a recuperar el acceso</p>
    
    <div class="recovery-steps">
        <div class="step-item">
            <div class="step-number" style="background: var(--livenza-orange);">1</div>
            <div class="step-text">
                <h4>Ingresa tu email</h4>
                <p>Te enviaremos un código de verificación de 6 dígitos</p>
            </div>
        </div>
        
        <div class="step-item">
            <div class="step-number" style="background: var(--livenza-coral);">2</div>
            <div class="step-text">
                <h4>Verifica tu identidad</h4>
                <p>Usa el código que recibirás en tu correo</p>
            </div>
        </div>
        
        <div class="step-item">
            <div class="step-number" style="background: var(--livenza-blue-light);">3</div>
            <div class="step-text">
                <h4>Crea nueva contraseña</h4>
                <p>Establece una contraseña segura (mínimo 8 caracteres)</p>
            </div>
        </div>
    </div>
    
    <div class="info-tip">
        <i class="fa-solid fa-clock" style="color: var(--livenza-orange);"></i>
        <p>El código de verificación expira en <strong>3 minutos</strong> por seguridad.</p>
    </div>
    
    <div class="info-tip" style="margin-top: 1rem; background: rgba(255,255,255,0.05);">
        <i class="fa-solid fa-shield-halved" style="color: var(--livenza-mint);"></i>
        <p>Si no encuentras el correo, revisa tu carpeta de spam.</p>
    </div>
    </div>
@endsection

@section('form-content')
    <h3>Recuperar contraseña</h3>
    <p class="auth-subtitle">Ingresa tu email para recibir un código</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        
        <div class="form-group">
            <label class="form-label">
                <i class="fa-regular fa-envelope"></i>
                Correo Electrónico
            </label>
            <div class="input-icon-wrapper">
                <i class="fa-regular fa-envelope input-icon"></i>
                <input type="email" 
                       name="email" 
                       class="form-control auth-input @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="correo@ejemplo.com">
            </div>
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-livenza">
            <span>Enviar código de 6 dígitos</span>
            <i class="fa-solid fa-paper-plane"></i>
        </button>

        <div class="auth-footer">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Volver al inicio de sesión
            </a>
        </div>
    </form>
@endsection