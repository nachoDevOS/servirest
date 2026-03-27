<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket - {{ $sale->code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 4px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 1px dashed #000; margin: 4px 0; }
        .row { display: flex; justify-content: space-between; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 14px; }
        h1 { font-size: 16px; }
        h2 { font-size: 13px; }
        @media print {
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="center">
        <h1>{{ config('app.name', 'ServiRest') }}</h1>
        <p>Sistema de Gestión de Restaurante</p>
    </div>
    <div class="separator"></div>

    <p><span class="bold">Comprobante:</span> {{ $sale->code }}</p>
    <p><span class="bold">Fecha:</span> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
    @if($sale->person)
        <p><span class="bold">Cliente:</span> {{ $sale->person->full_name }}</p>
        @if($sale->person->ci)
            <p><span class="bold">CI:</span> {{ $sale->person->ci }}</p>
        @endif
    @endif
    @if($sale->cashier && $sale->cashier->user)
        <p><span class="bold">Atendido por:</span> {{ $sale->cashier->user->name }}</p>
    @endif

    <div class="separator"></div>

    <div class="row bold">
        <span>Descripción</span>
        <span>Total</span>
    </div>
    <div class="separator"></div>

    @foreach($sale->saleDetails as $detail)
        <div>
            <div class="bold">{{ $detail->item->name ?? 'Producto' }}</div>
            <div class="row">
                <span>{{ $detail->quantity }} x Bs. {{ number_format($detail->price, 2) }}</span>
                <span>Bs. {{ number_format($detail->amount, 2) }}</span>
            </div>
        </div>
    @endforeach

    <div class="separator"></div>

    <div class="total-row">
        <span>TOTAL</span>
        <span>Bs. {{ number_format($sale->amount, 2) }}</span>
    </div>

    @foreach($sale->saleTransactions as $transaction)
        <div class="row">
            <span>{{ $transaction->paymentType }}</span>
            <span>Bs. {{ number_format($transaction->amount, 2) }}</span>
        </div>
    @endforeach

    @if($sale->amountChange > 0)
        <div class="row">
            <span>Cambio</span>
            <span>Bs. {{ number_format($sale->amountChange, 2) }}</span>
        </div>
    @endif

    <div class="separator"></div>

    @if($sale->observation)
        <p><span class="bold">Obs:</span> {{ $sale->observation }}</p>
        <div class="separator"></div>
    @endif

    <div class="center">
        <p>¡Gracias por su preferencia!</p>
        <p>{{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
