<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f8fb;
            padding: 30px 15px;
            color: #333;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #0d6efd, #198754);
            padding: 32px 36px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .header p {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            margin-top: 4px;
        }
        .body {
            padding: 36px;
        }
        .greeting {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #1a1a2e;
        }
        .message {
            font-size: 15px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .info-box {
            background: #f0f7ff;
            border-left: 4px solid #0d6efd;
            border-radius: 0 8px 8px 0;
            padding: 16px 20px;
            margin-bottom: 28px;
        }
        .info-box p {
            font-size: 14px;
            color: #333;
            margin-bottom: 6px;
        }
        .info-box p:last-child { margin-bottom: 0; }
        .info-box strong { color: #0d6efd; }
        .warning {
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            border-radius: 0 8px 8px 0;
            padding: 14px 20px;
            font-size: 13px;
            color: #7a6000;
            margin-bottom: 28px;
            line-height: 1.6;
        }
        .btn-wrap { text-align: center; margin-bottom: 28px; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #0d6efd, #198754);
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .footer {
            background: #f9f9f9;
            border-top: 1px solid #eee;
            padding: 20px 36px;
            text-align: center;
            font-size: 12px;
            color: #999;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MediCare Farmacia</h1>
            <p>Sistema de gestión farmacéutica</p>
        </div>

        <div class="body">
            <p class="greeting">Hola, {{ $user->name }}</p>
            <p class="message">
                Te informamos que se ha detectado un inicio de sesión exitoso en tu cuenta del sistema MediCare Farmacia.
            </p>

            <div class="info-box">
                <p><strong>Usuario:</strong> {{ $user->name }}</p>
                <p><strong>Correo:</strong> {{ $user->email }}</p>
                <p><strong>Rol:</strong> {{ ucfirst($user->role) }}</p>
                <p><strong>Fecha y hora:</strong> {{ $fecha }}</p>
            </div>

            <div class="warning">
                Si no fuiste tú quien inició sesión, comunícate de inmediato con el administrador del sistema para proteger tu cuenta.
            </div>

            <div class="btn-wrap">
                <a href="{{ config('app.url') }}/medicamentos" class="btn">
                    Ir al sistema
                </a>
            </div>
        </div>

        <div class="footer">
            Este correo fue enviado automáticamente por MediCare Farmacia.<br>
            Por favor no respondas a este mensaje.
        </div>
    </div>
</body>
</html>
