<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: Arial, sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fff; color: #111; padding: 30px; }

        .header { margin-bottom: 30px; border-bottom: 3px solid #c9a84c; padding-bottom: 16px; }
        .logo { font-size: 28px; font-weight: 900; letter-spacing: 4px; }
        .logo span { color: #c9a84c; }
        .subtitle { font-size: 11px; color: #666; margin-top: 4px; text-transform: uppercase; letter-spacing: 2px; }

        .info-box { background: #f9f9f9; border: 1px solid #e5e5e5; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px; }
        .info-box p { font-size: 12px; color: #444; margin-bottom: 4px; }
        .info-box strong { color: #111; }

        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        thead tr { background: #111; color: #fff; }
        thead th { padding: 10px 12px; text-align: left; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        tbody tr { border-bottom: 1px solid #eee; }
        tbody tr:nth-child(even) { background: #fafafa; }
        tbody td { padding: 9px 12px; color: #333; }

        .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .badge-activo    { background: #d1fae5; color: #065f46; }
        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-vencido   { background: #fee2e2; color: #991b1b; }
        .badge-cancelado { background: #fee2e2; color: #991b1b; }

        .gold { color: #c9a84c; font-weight: 700; }

        .footer { margin-top: 30px; padding-top: 12px; border-top: 1px solid #eee; font-size: 10px; color: #aaa; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo"><span>GAME</span>FLIX</div>
        <p class="subtitle">Reporte de alquileres</p>
    </div>

    <div class="info-box">
        <p><strong>Usuario:</strong> {{ $user->name }}</p>
        <p><strong>Correo:</strong> {{ $user->email }}</p>
        <p><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Total de alquileres:</strong> {{ $alquileres->count() }}</p>
        <p><strong>Total gastado:</strong> <span class="gold">${{ number_format($alquileres->sum('total'), 0, ',', '.') }}</span></p>
    </div>

    <table>
        <thead>
            <tr>
                
                <th>Producto</th>
                <th>Categoría</th>
                <th>Fecha inicio</th>
                <th>Fecha fin</th>
                <th>Días</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alquileres as $a)
            <tr>
                
                <td>{{ $a->producto->nombre ?? '—' }}</td>
                <td>{{ $a->producto->categoria ?? '—' }}</td>
                <td>{{ $a->fecha_inicio }}</td>
                <td>{{ $a->fecha_fin }}</td>
                <td>{{ $a->dias }}</td>
                <td class="gold">${{ number_format($a->total, 0, ',', '.') }}</td>
                <td>
                    <span class="badge badge-{{ $a->estado }}">{{ ucfirst($a->estado) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:20px;color:#aaa;">Sin alquileres registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © {{ date('Y') }} GameFlix — Documento generado automáticamente
    </div>

</body>
</html>