<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DailyMenu;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SaleDetailItemSaleStock;
use App\Models\SaleTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SaleController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Sale::with(['person', 'register', 'cashier'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhereHas('person', function ($pq) use ($search) {
                      $pq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('paternal_surname', 'like', "%{$search}%")
                         ->orWhere('ci', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('typeSale')) {
            $query->where('typeSale', $request->typeSale);
        }

        $sales = $query->paginate(20)->withQueryString();

        return Inertia::render('Sales/Index', [
            'sales'   => $sales,
            'filters' => $request->only(['search', 'status', 'typeSale']),
        ]);
    }

    public function create(): Response
    {
        $categories = Category::with(['items' => function ($q) {
            $q->where('status', 1)->whereNull('deleted_at');
        }])->where('status', 1)->whereNull('deleted_at')->get();

        $items = Item::with(['itemStocks' => function ($q) {
            $q->where('stock', '>', 0)->whereNull('deleted_at');
        }, 'category'])
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        $activeMenu = DailyMenu::with('items')->where('active', true)->latest()->first();

        $openCashier = $this->getOpenCashier(Auth::id());

        return Inertia::render('Sales/POS', [
            'categories'  => $categories,
            'items'       => $items,
            'activeMenu'  => $activeMenu,
            'openCashier' => $openCashier,
        ]);
    }

    public function edit(int $id): Response
    {
        $sale = Sale::with([
            'person',
            'saleDetails.item.category',
            'saleDetails.saleDetailItemSaleStock.itemStock',
            'saleTransactions',
        ])->findOrFail($id);

        $categories = Category::with(['items' => function ($q) {
            $q->where('status', 1)->whereNull('deleted_at');
        }])->where('status', 1)->whereNull('deleted_at')->get();

        $items = Item::with(['itemStocks' => function ($q) {
            $q->where('stock', '>', 0)->whereNull('deleted_at');
        }, 'category'])
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        $activeMenu  = DailyMenu::with('items')->where('active', true)->latest()->first();
        $openCashier = $this->getOpenCashier(Auth::id());

        return Inertia::render('Sales/POS', [
            'categories'  => $categories,
            'items'       => $items,
            'activeMenu'  => $activeMenu,
            'openCashier' => $openCashier,
            'sale'        => $sale,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'typeSale'              => 'required|string',
            'products'              => 'required|array|min:1',
            'products.*.item_id'    => 'required|integer|exists:items,id',
            'products.*.price'      => 'required|numeric|min:0',
            'products.*.quantity'   => 'required|integer|min:1',
            'products.*.amount'     => 'required|numeric|min:0',
            'amountTotalSale'       => 'required|numeric|min:0',
            'paymentType'           => 'required|in:Efectivo,Qr,Ambos',
        ]);

        $sale = DB::transaction(function () use ($request) {
            $openCashier = $this->getOpenCashier(Auth::id());

            $sale = Sale::create([
                'person_id'      => $request->person_id,
                'cashier_id'     => $openCashier?->id,
                'typeSale'       => $request->typeSale,
                'amount'         => $request->amountTotalSale,
                'amountReceived' => ($request->amountReceivedEfectivo ?? 0) + ($request->amountReceivedQr ?? 0),
                'amountChange'   => max(0, (($request->amountReceivedEfectivo ?? 0) + ($request->amountReceivedQr ?? 0)) - $request->amountTotalSale),
                'observation'    => $request->observation,
                'dateSale'       => now()->toDateString(),
                'status'         => 'Entregado',
            ]);

            foreach ($request->products as $product) {
                $saleDetail = SaleDetail::create([
                    'sale_id'      => $sale->id,
                    'item_id'      => $product['item_id'],
                    'typeSaleItem' => $product['typeSaleItem'] ?? $request->typeSale,
                    'price'        => $product['price'],
                    'quantity'     => $product['quantity'],
                    'amount'       => $product['amount'],
                ]);

                // Deduct stock using FIFO
                $this->deductStock($saleDetail, $product['item_id'], $product['quantity']);
            }

            // Create transaction record and sale transaction(s)
            $transaction = Transaction::create(['status' => 'Activo']);

            if ($request->paymentType === 'Ambos') {
                if ($request->amountReceivedEfectivo > 0) {
                    SaleTransaction::create([
                        'transaction_id' => $transaction->id,
                        'sale_id'        => $sale->id,
                        'paymentType'    => 'Efectivo',
                        'amount'         => $request->amountReceivedEfectivo,
                    ]);
                }
                if ($request->amountReceivedQr > 0) {
                    SaleTransaction::create([
                        'transaction_id' => $transaction->id,
                        'sale_id'        => $sale->id,
                        'paymentType'    => 'Qr',
                        'amount'         => $request->amountReceivedQr,
                    ]);
                }
            } else {
                SaleTransaction::create([
                    'transaction_id' => $transaction->id,
                    'sale_id'        => $sale->id,
                    'paymentType'    => $request->paymentType,
                    'amount'         => $request->amountTotalSale,
                ]);
            }

            return $sale;
        });

        return redirect()->route('sales.index')->with('success', "Venta {$sale->code} registrada correctamente.");
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'typeSale'            => 'required|string',
            'products'            => 'required|array|min:1',
            'products.*.item_id'  => 'required|integer|exists:items,id',
            'products.*.price'    => 'required|numeric|min:0',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.amount'   => 'required|numeric|min:0',
            'amountTotalSale'     => 'required|numeric|min:0',
            'paymentType'         => 'required|in:Efectivo,Qr,Ambos',
        ]);

        DB::transaction(function () use ($request, $id) {
            $sale = Sale::with(['saleDetails.saleDetailItemSaleStock', 'saleTransactions'])->findOrFail($id);

            // Revert old stock
            foreach ($sale->saleDetails as $detail) {
                foreach ($detail->saleDetailItemSaleStock as $stockEntry) {
                    $stock = ItemStock::find($stockEntry->itemStock_id);
                    if ($stock) {
                        $stock->increment('stock', $stockEntry->quantity);
                    }
                    $stockEntry->delete();
                }
                $detail->delete();
            }

            // Remove old transactions
            foreach ($sale->saleTransactions as $st) {
                $st->delete();
            }

            $sale->update([
                'person_id'      => $request->person_id,
                'typeSale'       => $request->typeSale,
                'amount'         => $request->amountTotalSale,
                'amountReceived' => ($request->amountReceivedEfectivo ?? 0) + ($request->amountReceivedQr ?? 0),
                'amountChange'   => max(0, (($request->amountReceivedEfectivo ?? 0) + ($request->amountReceivedQr ?? 0)) - $request->amountTotalSale),
                'observation'    => $request->observation,
            ]);

            foreach ($request->products as $product) {
                $saleDetail = SaleDetail::create([
                    'sale_id'      => $sale->id,
                    'item_id'      => $product['item_id'],
                    'typeSaleItem' => $product['typeSaleItem'] ?? $request->typeSale,
                    'price'        => $product['price'],
                    'quantity'     => $product['quantity'],
                    'amount'       => $product['amount'],
                ]);

                $this->deductStock($saleDetail, $product['item_id'], $product['quantity']);
            }

            $transaction = Transaction::create(['status' => 'Activo']);

            if ($request->paymentType === 'Ambos') {
                if ($request->amountReceivedEfectivo > 0) {
                    SaleTransaction::create([
                        'transaction_id' => $transaction->id,
                        'sale_id'        => $sale->id,
                        'paymentType'    => 'Efectivo',
                        'amount'         => $request->amountReceivedEfectivo,
                    ]);
                }
                if ($request->amountReceivedQr > 0) {
                    SaleTransaction::create([
                        'transaction_id' => $transaction->id,
                        'sale_id'        => $sale->id,
                        'paymentType'    => 'Qr',
                        'amount'         => $request->amountReceivedQr,
                    ]);
                }
            } else {
                SaleTransaction::create([
                    'transaction_id' => $transaction->id,
                    'sale_id'        => $sale->id,
                    'paymentType'    => $request->paymentType,
                    'amount'         => $request->amountTotalSale,
                ]);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Venta actualizada correctamente.');
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            $sale = Sale::with(['saleDetails.saleDetailItemSaleStock'])->findOrFail($id);

            // Revert stock
            foreach ($sale->saleDetails as $detail) {
                foreach ($detail->saleDetailItemSaleStock as $stockEntry) {
                    $stock = ItemStock::find($stockEntry->itemStock_id);
                    if ($stock) {
                        $stock->increment('stock', $stockEntry->quantity);
                    }
                    $stockEntry->delete();
                }
                $detail->delete();
            }

            $sale->update(['status' => 'Anulado']);
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Venta anulada correctamente.');
    }

    public function saleSuccess(int $id)
    {
        $sale = Sale::findOrFail($id);
        $sale->update(['status' => 'Entregado']);

        return redirect()->route('sales.index')->with('success', 'Venta marcada como entregada.');
    }

    public function ticket(int $id)
    {
        $sale = Sale::with([
            'person',
            'saleDetails.item',
            'saleTransactions',
            'cashier.user.person',
        ])->findOrFail($id);

        return view('print.ticket', compact('sale'));
    }

    public function comanda(int $id)
    {
        $sale = Sale::with([
            'person',
            'saleDetails.item.category',
            'restaurantTable',
        ])->findOrFail($id);

        return view('print.comanda', compact('sale'));
    }

    /**
     * Deduct item stock using FIFO (oldest expiration date first).
     */
    private function deductStock(SaleDetail $saleDetail, int $itemId, int $quantity): void
    {
        $item = Item::find($itemId);
        if (! $item) {
            return;
        }

        // Items without stock tracking (e.g. services or menu items without stock)
        $totalStock = ItemStock::where('item_id', $itemId)
            ->whereNull('deleted_at')
            ->sum('stock');

        if ($totalStock <= 0) {
            return; // No stock to deduct (might be a service-type item)
        }

        $remaining = $quantity;

        // FIFO: order by earliest expiration date, then by id
        $stocks = ItemStock::where('item_id', $itemId)
            ->where('stock', '>', 0)
            ->whereNull('deleted_at')
            ->orderBy('expirationDate')
            ->orderBy('id')
            ->get();

        foreach ($stocks as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $deduct = min($stock->stock, $remaining);

            SaleDetailItemSaleStock::create([
                'saleDetail_id' => $saleDetail->id,
                'itemStock_id'  => $stock->id,
                'quantity'      => $deduct,
            ]);

            $stock->decrement('stock', $deduct);
            $remaining -= $deduct;
        }
    }
}
