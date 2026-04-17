<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso del sistema - MediCare</title>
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
            background: linear-gradient(135deg, #198754, #0d6efd);
            padding: 32px 36px;
            text-align: center;
        }
        .header h1 { color: #fff; font-size: 26px; font-weight: 700; }
        .header p  { color: rgba(255,255,255,0.85); font-size: 14px; margin-top: 4px; }
        .body { padding: 36px; }
        .greeting { font-size: 17px; font-weight: 600; margin-bottom: 12px; color: #1a1a2e; }
        .message-box {
            background: #f0fff4;
            border-left: 4px solid #198754;
            border-radius: 0 8px 8px 0;
            padding: 18px 22px;
            margin: 20px 0 28px;
            font-size: 15px;
            color: #1a3d2b;
            line-height: 1.7;
        }
        .meta {
            font-size: 13px;
            color: #888;
            margin-bottom: 28px;
        }
        .btn-wrap { text-align: center; margin-bottom: 28px; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #198754, #0d6efd);
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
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
            <p>Aviso del sistema</p>
        </div>

        <div class="body">
            <p class="greeting">Hola, {{ $usuario->name }}</p>
            <p style="font-size:15px;color:#555;line-height:1.7;">
                El administrador del sistema tiene un aviso importante para ti:
            </p>

            <div class="message-box">
                {{ $mensaje }}
            </div>

            <p class="meta">Enviado el {{ $fecha }} por el administrador de MediCare Farmacia.</p>

            <div class="btn-wrap">
                <a href="{{ config('app.url') }}/medicamentos" class="btn">
                    Ir al sistema
                </a>
            </div>
        </div>

        <div class="footer">
            Este correo fue enviado desde MediCare Farmacia.<br>
            Por favor no respondas a este mensaje.
        </div>
    </div>
</body>
</html>
