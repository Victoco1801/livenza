@extends('auth.auth')

@section('title', 'Iniciar Sesión')

@section('info-content')

    <h2>¡Bienvenido a Livenza!</h2>
    <p class="info-subtitle">La plataforma inteligente para la gestión inmobiliaria</p>
    
    <div class="services-list">
        <h3>
            <i class="fa-solid fa-star" style="color: var(--livenza-orange);"></i>
            ¿Qué puedes hacer?
        </h3>
        
        <div class="service-item">
            <div class="service-icon" style="background: rgba(232, 93, 103, 0.15);">
                <i class="fa-solid fa-house-chimney" style="color: var(--livenza-coral);"></i>
            </div>
            <div class="service-text">
                <h4>Gestiona tus propiedades</h4>
                <p>Administra todo tu portafolio inmobiliario en un solo lugar</p>
            </div>
        </div>
        
        <div class="service-item">
            <div class="service-icon" style="background: rgba(243, 148, 70, 0.15);">
                <i class="fa-solid fa-users" style="color: var(--livenza-orange);"></i>
            </div>
            <div class="service-text">
                <h4>Clientes organizados</h4>
                <p>Base de datos completa de compradores e inquilinos</p>
            </div>
        </div>
        
        <div class="service-item">
            <div class="service-icon" style="background: rgba(90, 174, 214, 0.15);">
                <i class="fa-solid fa-chart-line" style="color: var(--livenza-blue-light);"></i>
            </div>
            <div class="service-text">
                <h4>Transacciones seguras</h4>
                <p>Seguimiento de ventas y alquileres en tiempo real</p>
            </div>
        </div>
    </div>
    
@endsection

@section('form-content')
    <h3>Iniciar Sesión</h3>
    <p class="auth-subtitle">Ingresa tus credenciales para continuar</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="form-group">
            <label class="form-label">
                <i class="fa-solid fa-user"></i>
                Correo Electrónico / Usuario
            </label>
            <div class="input-icon-wrapper">
                <i class="fa-solid fa-user input-icon"></i>
                <input type="email" 
                       name="email" 
                       class="form-control auth-input @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="correo@livenza.com">
            </div>
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fa-solid fa-lock"></i>
                Contraseña
            </label>
            <div class="input-icon-wrapper password-wrapper">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control auth-input @error('password') is-invalid @enderror" 
                       required
                       placeholder="*******">
                <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
            </div>
        </div>

        <div class="form-options">

            <a href="{{ route('password.request') }}" class="forgot-link">
                ¿Olvidaste tu contraseña?
            </a>
        </div>

        <button type="submit" class="btn-livenza">
            <span>Ingresar</span>
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            
            if (togglePassword && password) {
                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
@endsection