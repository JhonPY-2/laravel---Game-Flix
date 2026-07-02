<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alquiler Confirmado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f4f8;
            padding: 40px 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .header p {
            color: #a0aec0;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            background: #48bb78;
            color: white;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .body {
            padding: 36px 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #444;
        }
        .greeting span {
            font-weight: 700;
            color: #1a1a2e;
        }
        .product-card {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 24px;
        }
        .product-card h2 {
            font-size: 18px;
            color: #1a1a2e;
            margin-bottom: 4px;
        }
        .product-card .label {
            font-size: 12px;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .details-table tr {
            border-bottom: 1px solid #edf2f7;
        }
        .details-table tr:last-child {
            border-bottom: none;
        }
        .details-table td {
            padding: 12px 4px;
            font-size: 14px;
        }
        .details-table td:first-child {
            color: #718096;
            width: 45%;
        }
        .details-table td:last-child {
            color: #1a1a2e;
            font-weight: 600;
            text-align: right;
        }
        .total-row td {
            padding-top: 16px !important;
            font-size: 16px !important;
        }
        .total-row td:last-child {
            color: #2b6cb0 !important;
            font-size: 20px !important;
        }
        .footer {
            background: #f7fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 30px;
            text-align: center;
        }
        .footer p {
            font-size: 13px;
            color: #718096;
            line-height: 1.6;
        }
        .footer strong {
            color: #1a1a2e;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <h1>¡Alquiler Confirmado!</h1>
            <p>Resumen de tu reserva</p>
            <span class="badge">✓ Pendiente de entrega</span>
        </div>

        <div class="body">
            <p class="greeting">
                Hola, <span>{{ $userName }}</span>. Tu alquiler ha sido registrado exitosamente. Aquí tienes el resumen:
            </p>

            <div class="product-card">
                <p class="label">Producto alquilado</p>
                <h2>{{ $productoNombre }}</h2>
            </div>

            <table class="details-table">
                <tr>
                    <td>📅 Fecha de inicio</td>
                    <td>{{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>📅 Fecha de fin</td>
                    <td>{{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>🕐 Días de alquiler</td>
                    <td>{{ $dias }} día{{ $dias > 1 ? 's' : '' }}</td>
                </tr>
                <tr>
                    <td>💳 Método de pago</td>
                    <td>{{ ucfirst($metodoPago) }}</td>
                </tr>
                <tr class="total-row">
                    <td>💰 Total</td>
                    <td>${{ number_format($total, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
            <p style="margin-top: 8px;"><strong>Equipo de Alquileres</strong></p>
        </div>

    </div>
</body>
</html>