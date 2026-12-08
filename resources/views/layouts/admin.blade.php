<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livenza App - enlinea</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/livenza-alerts.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
        <!-- Nuestro CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('icono/livenza_icono.png') }}">

</head>
<body>
    <div class="livenza-container">
        <!-- Sidebar -->
        <div class="livenza-sidebar">
            <div class="sidebar-header">
                <img src="{{ asset('logo/Livenza_negro.png') }}" alt="Livenza App" class="sidebar-logo">
                <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Cerrar menu">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-house" aria-hidden="true"></i><span>Inicio</span></a>
                <a href="{{ route('profile.show') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="fa-solid fa-user" aria-hidden="true"></i><span>Perfil</span></a>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Usuarios</span></a>
                <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span>Categorías</span></a>
                <a href="{{ route('properties.index') }}" class="sidebar-link {{ request()->routeIs('properties.*') ? 'active' : '' }}"><i class="fa-solid fa-building" aria-hidden="true"></i><span>Propiedades</span></a>
                <a href="{{ route('clients.index') }}" class="sidebar-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"><i class="fa-solid fa-id-card" aria-hidden="true"></i><span>Clientes</span></a>
                <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"><i class="fa-solid fa-money-bill-transfer" aria-hidden="true"></i><span>Transacciones</span></a>
            </nav>
            
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" data-livenza-confirm="logout" data-confirm-title="Cerrar sesión" data-confirm-text="Tu sesión actual se cerrará inmediatamente. ¿Deseas continuar?" data-confirm-button="Sí, cerrar sesión" data-cancel-button="Cancelar">
                    @csrf
                    <button type="submit" class="logout-button"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span>Cerrar Sesión</span></button>
                </form>
            </div>
        </div>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Contenido principal -->
        <div class="livenza-main">
            <!-- Header -->
            <header class="livenza-header">
                <div class="header-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Abrir o cerrar menu" aria-expanded="true">
                        <span class="sidebar-toggle-icon"><i class="fa-solid fa-bars" aria-hidden="true"></i></span>
                    </button>
                    <span class="header-title">Bienvenid@ a Livenza App</span>
                </div>
                
                <div class="header-user">
                    <a href="{{ route('profile.show') }}" class="header-user-link">
                        <span class="user-info">{{ Auth::user()->name }}</span>
                        <div class="user-avatar">
                            @if (Auth::user()->photo)
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto de {{ Auth::user()->name }}" class="user-avatar-image">
                            @else
                                {{ substr(Auth::user()->name, 0, 1) }}
                            @endif
                        </div>
                    </a>
                </div>
            </header>

            <!-- Contenido dinámico -->
            <main class="livenza-content">
                @yield('content')
            </main>
        </div>
    </div>

    @php
        $adminAlertData = [
            'success' => session('success'),
            'error' => $errors->any() ? null : session('error'),
            'errors' => $errors->all(),
            'warning' => session('warning'),
            'info' => session('info'),
        ];
    @endphp

    <script id="admin-alert-data" type="application/json">@json($adminAlertData)</script>

    <script>
        (function () {
            var body = document.body;
            var toggleBtn = document.getElementById('sidebarToggle');
            var closeBtn = document.getElementById('sidebarClose');
            var overlay = document.getElementById('sidebarOverlay');

            if (!toggleBtn || !closeBtn || !overlay) {
                return;
            }

            function isMobile() {
                return window.matchMedia('(max-width: 1024px)').matches;
            }

            function updateAriaState() {
                var expanded = isMobile()
                    ? body.classList.contains('sidebar-open')
                    : !body.classList.contains('sidebar-collapsed');
                toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            }

            function toggleSidebar() {
                if (isMobile()) {
                    body.classList.toggle('sidebar-open');
                } else {
                    body.classList.toggle('sidebar-collapsed');
                }
                updateAriaState();
            }

            function closeSidebar() {
                if (isMobile()) {
                    body.classList.remove('sidebar-open');
                } else {
                    body.classList.add('sidebar-collapsed');
                }
                updateAriaState();
            }

            toggleBtn.addEventListener('click', toggleSidebar);
            closeBtn.addEventListener('click', closeSidebar);
            overlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function () {
                if (isMobile()) {
                    body.classList.remove('sidebar-collapsed');
                } else {
                    body.classList.remove('sidebar-open');
                }
                updateAriaState();
            });

            updateAriaState();
        })();

        document.addEventListener('DOMContentLoaded', function () {
            if (window.LivenzaAlerts) {
                window.LivenzaAlerts.consumeAlertDataFromElement('admin-alert-data');
                window.LivenzaAlerts.bindDeleteConfirmations();
            }
        });
    </script>
</body>
</html>
