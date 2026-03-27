<?php

namespace App\Http\Controllers;

use App\Models\DailyMenu;
use Inertia\Inertia;
use Inertia\Response;

class MenuDisplayController extends Controller
{
    public function index(): Response
    {
        $activeMenu = DailyMenu::with(['items' => function ($q) {
            $q->where('status', 1)
              ->whereNull('items.deleted_at')
              ->with('category')
              ->where('show_in_display', true);
        }])->where('active', true)->latest()->first();

        $itemsByCategory = [];
        if ($activeMenu) {
            $itemsByCategory = $activeMenu->items->groupBy(fn ($item) => $item->category?->name ?? 'Sin categoría');
        }

        return Inertia::render('MenuDisplay/Index', [
            'activeMenu'       => $activeMenu,
            'itemsByCategory'  => $itemsByCategory,
        ]);
    }
}
