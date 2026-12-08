<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #F4F7F6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        
        /* Header con degradado Livenza: Blanco -> Orange -> Coral */
        .header { 
            background: linear-gradient(130deg, #FFFFFF 25%, #F39446 70%, #E85D67 95%); 
            padding: 40px 20px; 
            text-align: center; 
        }
        
        .logo { max-width: 220px; height: auto; }
        
        .content { padding: 40px; text-align: center; color: #1B263B; }
        
        h2 { font-size: 24px; font-weight: 800; margin-bottom: 10px; color: #000; }
        p { font-size: 15px; color: #555; line-height: 1.6; }

        /* Contenedor del Token */
        .token-box {
            background-color: #F4F7F6;
            border: 2px dashed #F39446;
            border-radius: 16px;
            padding: 25px;
            margin: 30px 0;
        }
        
        .token-number {
            font-family: 'Courier New', monospace;
            font-size: 42px;
            font-weight: 900;
            letter-spacing: 12px;
            color: #1B263B;
            margin: 0;
            display: block;
        }

        .warning-text {
            background: #fff5f5;
            color: #E85D67;
            display: inline-block;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer { 
            background: #1B263B; 
            color: #ffffff; 
            padding: 30px; 
            text-align: center; 
            font-size: 11px;
            opacity: 0.9;
        }

        .footer p { color: #fff; margin: 5px 0; opacity: 0.7; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <img src="{{ $message->embed(public_path('logo/Livenza_negro.png')) }}" alt='Livenza App' class='logo'>
        </div>
        
        <div class='content'>
            <h2>Hola, {{ $name }}</h2>
            <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en <strong>Livenza App</strong>.</p>
            
            <p style="margin-top: 25px; margin-bottom: 0; font-weight: bold; color: #1B263B;">
                Tu código de verificación es:
            </p>
            
            <div class='token-box'>
                <span class='token-number'>{{ $code }}</span>
            </div>
            
            <div class="warning-text">
                ⚠️ El código expira en 3 minutos
            </div>
            
            <p style='font-size: 13px; color: #999; margin-top: 35px;'>
                Si no has solicitado este cambio, puedes ignorar este correo con total seguridad. Tu cuenta permanece protegida.
            </p>
        </div>
        
        <div class='footer'>
            <strong>&copy; {{ date('Y') }} Livenza App - Gestión Inmobiliaria</strong>
            <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
        </div>
    </div>
</body>
</html>