<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livenza - @yield('title')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('icono/livenza_icono.png') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/livenza-alerts.js') }}"></script>
</head>
<body class="livenza-auth-page">
    <!-- Lado Izquierdo - Información Dinámica -->
    <div class="auth-info-side">
        <div class="info-content">
            @yield('info-content')
        </div>
    </div>

    <!-- Lado Derecho - Formulario -->
    <div class="auth-form-side">
        <div class="auth-form-container">
            <img src="{{ asset('logo/Livenza_negro.png') }}" class="auth-logo-right" alt="Livenza">

            @yield('form-content')
        </div>
    </div>

    @php
        $authAlertData = [
            'success' => session('success'),
            'error' => $errors->any() ? null : session('error'),
            'errors' => $errors->all(),
            'warning' => session('warning'),
            'info' => session('info'),
        ];
    @endphp

    <script id="auth-alert-data" type="application/json">@json($authAlertData)</script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.LivenzaAlerts) {
                window.LivenzaAlerts.consumeAlertDataFromElement('auth-alert-data');
            }
        });
    </script>
</body>
</html>