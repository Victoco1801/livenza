@extends('auth.auth')

@section('title', 'Nueva Contraseña')

@section('info-content')
    <div class="auth-reset-info">

    
    <h2>Establece tu nueva contraseña</h2>
    <p class="info-subtitle">Ya casi terminas, crea una contraseña segura</p>
    
    <div class="password-requirements">
        <h4><i class="fa-solid fa-shield-halved"></i> Requisitos de seguridad:</h4>
        <ul style="list-style: none; padding: 0;">
            <li class="requirement-item" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.8rem;">
                <i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i>
                Mínimo <strong>8 caracteres</strong>
            </li>
            <li class="requirement-item" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.8rem;">
                <i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i>
                Mezcla de <strong>letras y números</strong> (recomendado)
            </li>
            <li class="requirement-item" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.8rem;">
                <i class="fa-solid fa-circle-check" style="color: var(--livenza-mint);"></i>
                No uses contraseñas anteriores
            </li>
        </ul>
    </div>
    
    <div class="success-message" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: rgba(120, 201, 163, 0.2); border-radius: 12px; margin-top: 1.5rem;">
        <i class="fa-solid fa-circle-check" style="color: var(--livenza-mint); font-size: 1.5rem;"></i>
        <p style="margin: 0;">Después de esto podrás acceder con tu nueva contraseña</p>
    </div>
    </div>
@endsection

@section('form-content')
    <h3>Crear nueva contraseña</h3>
    <p class="auth-subtitle">Ingresa y confirma tu nueva contraseña</p>

    <form method="POST" action="{{ route('password.update') }}" id="resetPasswordForm">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="code" value="{{ $code }}">
        
        <div class="form-group">
            <label class="form-label">
                <i class="fa-solid fa-lock"></i>
                Nueva Contraseña
            </label>
            <div class="input-icon-wrapper password-wrapper">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" 
                       name="password" 
                       id="password"
                       class="form-control auth-input" 
                       required
                       minlength="8"
                       autofocus
                       placeholder="••••••••">
                <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fa-solid fa-lock"></i>
                Confirmar Contraseña
            </label>
            <div class="input-icon-wrapper password-wrapper">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation"
                       class="form-control auth-input" 
                       required
                       minlength="8"
                       placeholder="••••••••">
                <i class="fa-regular fa-eye toggle-password" id="toggleConfirmPassword"></i>
            </div>
        </div>

        <!-- Indicador de fuerza de contraseña (opcional pero útil) -->
        <div class="password-strength" style="margin-bottom: 1.5rem;">
            <div style="display: flex; gap: 4px; height: 4px;">
                <div id="strength-1" style="flex: 1; background: #e5e7eb; border-radius: 2px; transition: all 0.3s;"></div>
                <div id="strength-2" style="flex: 1; background: #e5e7eb; border-radius: 2px; transition: all 0.3s;"></div>
                <div id="strength-3" style="flex: 1; background: #e5e7eb; border-radius: 2px; transition: all 0.3s;"></div>
            </div>
            <p id="strength-text" style="font-size: 0.7rem; margin-top: 0.3rem; color: #6b7280;"></p>
        </div>

        <button type="submit" class="btn-livenza">
            <span>Actualizar Contraseña</span>
            <i class="fa-solid fa-check-circle"></i>
        </button>

        <div class="auth-footer">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Volver al login
            </a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle para mostrar/ocultar contraseña
            const togglePassword = document.querySelector('#togglePassword');
            const toggleConfirm = document.querySelector('#toggleConfirmPassword');
            const password = document.querySelector('#password');
            const confirmPassword = document.querySelector('#password_confirmation');
            
            if (togglePassword && password) {
                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
            
            if (toggleConfirm && confirmPassword) {
                toggleConfirm.addEventListener('click', function() {
                    const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPassword.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }

            // Medidor de fuerza de contraseña (opcional)
            if (password) {
                password.addEventListener('input', function() {
                    const value = this.value;
                    const strength1 = document.getElementById('strength-1');
                    const strength2 = document.getElementById('strength-2');
                    const strength3 = document.getElementById('strength-3');
                    const strengthText = document.getElementById('strength-text');
                    
                    // Resetear colores
                    strength1.style.backgroundColor = '#e5e7eb';
                    strength2.style.backgroundColor = '#e5e7eb';
                    strength3.style.backgroundColor = '#e5e7eb';
                    
                    if (value.length === 0) {
                        strengthText.textContent = '';
                        return;
                    }
                    
                    // Calcular fuerza
                    let strength = 0;
                    if (value.length >= 8) strength++;
                    if (value.match(/[A-Z]/)) strength++;
                    if (value.match(/[0-9]/)) strength++;
                    if (value.match(/[^A-Za-z0-9]/)) strength++;
                    
                    // Normalizar a 3 niveles
                    let level = 0;
                    if (value.length >= 8) level = 1;
                    if (value.length >= 8 && (value.match(/[A-Z]/) || value.match(/[0-9]/))) level = 2;
                    if (value.length >= 8 && value.match(/[A-Z]/) && value.match(/[0-9]/)) level = 3;
                    
                    // Colorear según nivel
                    if (level >= 1) {
                        strength1.style.backgroundColor = '#F39446'; // Naranja para básico
                    }
                    if (level >= 2) {
                        strength2.style.backgroundColor = '#5BAED6'; // Azul para medio
                    }
                    if (level >= 3) {
                        strength3.style.backgroundColor = '#78C9A3'; // Verde para fuerte
                    }
                    
                    // Texto
                    if (level === 1) strengthText.textContent = 'Básica';
                    else if (level === 2) strengthText.textContent = 'Buena';
                    else if (level === 3) strengthText.textContent = 'Segura';
                    else strengthText.textContent = 'Muy débil';
                });
            }
        });
    </script>
@endsection