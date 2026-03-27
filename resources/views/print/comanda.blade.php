<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda - {{ $sale->code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 14px; width: 80mm; margin: 0 auto; padding: 8px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 2px dashed #000; margin: 6px 0; }
        h1 { font-size: 20px; }
        h2 { font-size: 16px; }
        .item { margin: 6px 0; }
        .category { font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="center">
        <h1>COMANDA</h1>
        <h2>{{ $sale->code }}</h2>
        <p>{{ $sale->created_at->format('d/m/Y H:i') }}</p>
    </div>

    @if($sale->restaurantTable)
        <div class="center bold" style="font-size: 18px; margin: 8px 0;">
            MESA: {{ $sale->restaurantTable->name ?? $sale->restaurantTable->number }}
        </div>
    @endif

    <div class="separator"></div>

    @foreach($sale->saleDetails as $detail)
        <div class="item">
            @if($detail->item && $detail->item->category)
                <div class="category">{{ $detail->item->category->name }}</div>
            @endif
            <div class="bold" style="font-size: 16px;">{{ $detail->quantity }}x {{ $detail->item->name ?? 'Producto' }}</div>
        </div>
    @endforeach

    <div class="separator"></div>

    @if($sale->observation)
        <div>
            <div class="bold">OBSERVACIÓN:</div>
            <div>{{ $sale->observation }}</div>
        </div>
        <div class="separator"></div>
    @endif

    <div class="center" style="font-size: 11px;">
        <p>{{ config('app.name', 'ServiRest') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
