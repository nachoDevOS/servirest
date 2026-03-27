<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Mesa - {{ $table->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background: white; }
        .card { text-align: center; padding: 32px; border: 2px solid #333; border-radius: 12px; width: 250px; }
        h1 { font-size: 24px; margin-bottom: 4px; }
        p { font-size: 14px; color: #555; margin-bottom: 16px; }
        .qr { margin: 16px auto; }
        .instructions { font-size: 12px; color: #777; margin-top: 16px; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ config('app.name', 'ServiRest') }}</h1>
        <p>Mesa {{ $table->number }} - {{ $table->name }}</p>
        <p>Capacidad: {{ $table->capacity }} personas</p>

        <div class="qr">
            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(180)->generate(url('/mesa/' . $table->token)) !!}
        </div>

        <div class="instructions">
            <p>Escanea el código QR para ver el menú y realizar tu pedido</p>
        </div>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
