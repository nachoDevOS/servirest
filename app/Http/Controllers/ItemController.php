<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    public function index(): Response
    {
        $items = Item::with(['category'])
            ->latest()
            ->paginate(20);

        $categories = Category::where('status', 1)->whereNull('deleted_at')->get();

        return Inertia::render('Items/Index', [
            'items'      => $items,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'typeSale'    => 'required|string',
            'status'      => 'boolean',
            'image'       => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $storageController = new StorageController();
            $imagePath = $storageController->storeImage($request->file('image'), 'items');
        }

        Item::create([
            'category_id'     => $request->category_id,
            'name'            => $request->name,
            'price'           => $request->price,
            'details'         => $request->details,
            'observation'     => $request->observation,
            'typeSale'        => $request->typeSale,
            'status'          => $request->boolean('status', true) ? 1 : 0,
            'show_in_display' => $request->boolean('show_in_display', false),
            'image'           => $imagePath,
        ]);

        return redirect()->route('items.index')->with('success', 'Producto creado correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'typeSale'    => 'required|string',
            'image'       => 'nullable|image|max:2048',
        ]);

        $item = Item::findOrFail($id);

        $imagePath = $item->image;
        if ($request->hasFile('image')) {
            $storageController = new StorageController();
            $imagePath = $storageController->storeImage($request->file('image'), 'items');
        }

        $item->update([
            'category_id'     => $request->category_id,
            'name'            => $request->name,
            'price'           => $request->price,
            'details'         => $request->details,
            'observation'     => $request->observation,
            'typeSale'        => $request->typeSale,
            'status'          => $request->boolean('status', true) ? 1 : 0,
            'show_in_display' => $request->boolean('show_in_display', false),
            'image'           => $imagePath,
        ]);

        return redirect()->route('items.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function show(int $id): Response
    {
        $item = Item::with([
            'category',
            'itemStocks' => function ($q) {
                $q->whereNull('deleted_at')->orderBy('expirationDate');
            },
        ])->findOrFail($id);

        return Inertia::render('Items/Show', [
            'item' => $item,
        ]);
    }

    public function storeStock(Request $request, int $id)
    {
        $request->validate([
            'lote'           => 'nullable|string|max:100',
            'expirationDate' => 'nullable|date',
            'pricePurchase'  => 'nullable|numeric|min:0',
            'quantity'       => 'required|integer|min:1',
            'type'           => 'nullable|string',
            'observation'    => 'nullable|string',
        ]);

        $item = Item::findOrFail($id);

        ItemStock::create([
            'item_id'        => $item->id,
            'lote'           => $request->lote,
            'expirationDate' => $request->expirationDate,
            'pricePurchase'  => $request->pricePurchase,
            'quantity'       => $request->quantity,
            'stock'          => $request->quantity,
            'type'           => $request->type ?? 'Entrada',
            'observation'    => $request->observation,
        ]);

        return back()->with('success', 'Stock agregado correctamente.');
    }

    public function destroyStock(int $id, int $stockId)
    {
        $stock = ItemStock::where('item_id', $id)->findOrFail($stockId);

        $stock->delete();

        return back()->with('success', 'Lote de stock eliminado correctamente.');
    }

    public function salesHistoryList(Request $request, int $id)
    {
        $history = SaleDetail::with(['sale.person', 'sale.register'])
            ->where('item_id', $id)
            ->whereNull('deleted_at')
            ->whereHas('sale', function ($q) {
                $q->whereNull('deleted_at');
            })
            ->latest()
            ->paginate(15);

        return response()->json($history);
    }
}
