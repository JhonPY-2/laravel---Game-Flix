<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #111; padding: 40px; }
        h1   { color: #c9a84c; font-size: 28px; margin-bottom: 4px; }
        .sub { color: #888; font-size: 12px; margin-bottom: 32px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th   { background: #f5f5f5; padding: 10px; text-align: left; }
        td   { padding: 10px; border-bottom: 1px solid #eee; }
        .total { font-size: 16px; font-weight: bold; margin-top: 24px; text-align: right; }
    </style>
</head>
<body>
    <h1>GAMEFLIX</h1>
    <p class="sub">Comprobante de alquiler · Generado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <tr><th>Campo</th><th>Detalle</th></tr>
       
        <tr><td>Usuario</td>       <td>{{ $alquiler->user->name }} — {{ $alquiler->user->email }}</td></tr>
        <tr><td>Producto</td>      <td>{{ $alquiler->producto->nombre }}</td></tr>
        <tr><td>Categoría</td>     <td>{{ $alquiler->producto->categoria }}</td></tr>
        <tr><td>Plataforma</td>    <td>{{ $alquiler->producto->plataforma }}</td></tr>
        <tr><td>Fecha inicio</td>  <td>{{ $alquiler->fecha_inicio }}</td></tr>
        <tr><td>Fecha fin</td>     <td>{{ $alquiler->fecha_fin }}</td></tr>
        <tr><td>Estado</td>        <td>{{ ucfirst($alquiler->estado) }}</td></tr>
    </table>

    <p class="total">Total: ${{ number_format($alquiler->total, 0, ',', '.') }}</p>
</body>
</html>