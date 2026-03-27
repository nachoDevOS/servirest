<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja - {{ $cashier->title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 8px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 1px dashed #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 13px; }
        h1 { font-size: 16px; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="center">
        <h1>{{ config('app.name', 'ServiRest') }}</h1>
        <p class="bold">CIERRE DE CAJA</p>
    </div>

    <div class="separator"></div>

    <p><span class="bold">Caja:</span> {{ $cashier->title }}</p>
    <p><span class="bold">Cajero:</span> {{ $cashier->user->name ?? 'N/A' }}</p>
    <p><span class="bold">Apertura:</span> {{ $cashier->created_at->format('d/m/Y H:i') }}</p>
    <p><span class="bold">Cierre:</span> {{ $cashier->closed_at ? \Carbon\Carbon::parse($cashier->closed_at)->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>

    <div class="separator"></div>

    <div class="row">
        <span>Monto Apertura</span>
        <span>Bs. {{ number_format($cashier->amountOpening, 2) }}</span>
    </div>
    <div class="row">
        <span>Ingresos Efectivo</span>
        <span>Bs. {{ number_format($money['efectivoIn'], 2) }}</span>
    </div>
    <div class="row">
        <span>Ingresos QR</span>
        <span>Bs. {{ number_format($money['qrIn'], 2) }}</span>
    </div>
    <div class="row">
        <span>Egresos Efectivo</span>
        <span>Bs. {{ number_format($money['efectivoOut'], 2) }}</span>
    </div>
    <div class="row">
        <span>Egresos QR</span>
        <span>Bs. {{ number_format($money['qrOut'], 2) }}</span>
    </div>

    <div class="separator"></div>

    <div class="total-row">
        <span>MONTO ESPERADO</span>
        <span>Bs. {{ number_format($cashier->amountExpectedClosing ?? 0, 2) }}</span>
    </div>
    <div class="total-row">
        <span>MONTO CONTADO</span>
        <span>Bs. {{ number_format($cashier->amountClosed ?? 0, 2) }}</span>
    </div>

    @if(($cashier->amountMissing ?? 0) > 0)
        <div class="row bold" style="color: red;">
            <span>FALTANTE</span>
            <span>Bs. {{ number_format($cashier->amountMissing, 2) }}</span>
        </div>
    @endif

    @if(($cashier->amountLeftover ?? 0) > 0)
        <div class="row bold">
            <span>SOBRANTE</span>
            <span>Bs. {{ number_format($cashier->amountLeftover, 2) }}</span>
        </div>
    @endif

    <div class="separator"></div>

    <p><span class="bold">Total Ventas:</span> {{ $cashier->sales->where('deleted_at', null)->count() }}</p>

    @if($cashier->observation)
        <p><span class="bold">Obs:</span> {{ $cashier->observation }}</p>
    @endif

    <div class="separator"></div>

    <div class="center">
        <p>Firma del Cajero: ____________________</p>
        <p>Firma Supervisor: ____________________</p>
        <p style="margin-top: 12px;">{{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
