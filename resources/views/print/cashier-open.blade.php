<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apertura de Caja - {{ $cashier->title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 8px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 1px dashed #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; }
        h1 { font-size: 16px; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="center">
        <h1>{{ config('app.name', 'ServiRest') }}</h1>
        <p class="bold">APERTURA DE CAJA</p>
    </div>

    <div class="separator"></div>

    <p><span class="bold">Caja:</span> {{ $cashier->title }}</p>
    <p><span class="bold">Cajero:</span> {{ $cashier->user->name ?? 'N/A' }}</p>
    <p><span class="bold">Fecha:</span> {{ $cashier->created_at->format('d/m/Y H:i') }}</p>

    <div class="separator"></div>

    <div class="row bold">
        <span>Monto de Apertura</span>
        <span>Bs. {{ number_format($cashier->amountOpening, 2) }}</span>
    </div>

    @php
        $openDetail = $cashier->movements->where('type', 'Apertura')->first();
        $detailCashes = $openDetail?->details?->first()?->detailCashes ?? collect();
    @endphp

    @if($detailCashes->count() > 0)
        <div class="separator"></div>
        <p class="bold">Detalle de Billetes/Monedas:</p>
        @foreach($detailCashes as $cash)
            @if($cash->quantity > 0)
                <div class="row">
                    <span>{{ $cash->quantity }}x Bs. {{ number_format($cash->cash_value, 2) }}</span>
                    <span>Bs. {{ number_format($cash->cash_value * $cash->quantity, 2) }}</span>
                </div>
            @endif
        @endforeach
    @endif

    <div class="separator"></div>

    @if($cashier->observation)
        <p><span class="bold">Obs:</span> {{ $cashier->observation }}</p>
        <div class="separator"></div>
    @endif

    <div class="center">
        <p>Firma del Cajero: ____________________</p>
        <p style="margin-top: 16px;">{{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
