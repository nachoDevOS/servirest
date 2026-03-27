<?php

namespace App\Http\Controllers;

use App\Models\DailyMenu;
use App\Models\Item;
use App\Models\RestaurantTable;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class TableOrderController extends Controller
{
    public function show(string $token): Response
    {
        $table = RestaurantTable::where('token', $token)->where('active', true)->firstOrFail();

        $activeMenu = DailyMenu::with(['items' => function ($q) {
            $q->where('status', 1)
              ->whereNull('items.deleted_at')
              ->with('category');
        }])->where('active', true)->latest()->first();

        $items = [];
        if ($activeMenu) {
            $items = $activeMenu->items->groupBy('category.name');
        }

        return Inertia::render('TableOrder/Show', [
            'table'      => $table,
            'activeMenu' => $activeMenu,
            'items'      => $items,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $request->validate([
            'products'            => 'required|array|min:1',
            'products.*.item_id'  => 'required|integer|exists:items,id',
            'products.*.price'    => 'required|numeric|min:0',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.amount'   => 'required|numeric|min:0',
        ]);

        $table = RestaurantTable::where('token', $token)->where('active', true)->firstOrFail();

        DB::transaction(function () use ($request, $table) {
            $total = collect($request->products)->sum('amount');

            $sale = Sale::create([
                'restaurant_table_id' => $table->id,
                'cashier_id'          => null,
                'person_id'           => null,
                'typeSale'            => 'Mesa',
                'amount'              => $total,
                'amountReceived'      => 0,
                'amountChange'        => 0,
                'dateSale'            => now()->toDateString(),
                'status'              => 'Pedido',
            ]);

            foreach ($request->products as $product) {
                SaleDetail::create([
                    'sale_id'      => $sale->id,
                    'item_id'      => $product['item_id'],
                    'typeSaleItem' => 'Mesa',
                    'price'        => $product['price'],
                    'quantity'     => $product['quantity'],
                    'amount'       => $product['amount'],
                ]);
            }
        });

        return back()->with('success', 'Pedido enviado correctamente. El equipo lo preparará pronto.');
    }
}
