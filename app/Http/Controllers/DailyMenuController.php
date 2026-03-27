<?php

namespace App\Http\Controllers;

use App\Models\DailyMenu;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DailyMenuController extends Controller
{
    public function index(): Response
    {
        $menus = DailyMenu::with('items')->latest()->paginate(15);

        return Inertia::render('DailyMenus/Index', [
            'menus' => $menus,
        ]);
    }

    public function create(): Response
    {
        $items = Item::with('category')
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return Inertia::render('DailyMenus/Form', [
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'date'        => 'required|date',
            'items'       => 'nullable|array',
            'items.*'     => 'integer|exists:items,id',
            'observation' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $menu = DailyMenu::create([
                'title'       => $request->title,
                'date'        => $request->date,
                'active'      => false,
                'observation' => $request->observation,
            ]);

            if ($request->items) {
                $menu->allItems()->sync($request->items);
            }
        });

        return redirect()->route('daily-menus.index')->with('success', 'Menú del día creado correctamente.');
    }

    public function edit(int $id): Response
    {
        $menu = DailyMenu::with('allItems')->findOrFail($id);

        $items = Item::with('category')
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return Inertia::render('DailyMenus/Form', [
            'menu'  => $menu,
            'items' => $items,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'date'        => 'required|date',
            'items'       => 'nullable|array',
            'items.*'     => 'integer|exists:items,id',
            'observation' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $id) {
            $menu = DailyMenu::findOrFail($id);

            $menu->update([
                'title'       => $request->title,
                'date'        => $request->date,
                'observation' => $request->observation,
            ]);

            $menu->allItems()->sync($request->items ?? []);
        });

        return redirect()->route('daily-menus.index')->with('success', 'Menú actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        $menu = DailyMenu::findOrFail($id);
        $menu->delete();

        return redirect()->route('daily-menus.index')->with('success', 'Menú eliminado correctamente.');
    }

    public function toggleActive(int $id)
    {
        DB::transaction(function () use ($id) {
            $menu = DailyMenu::findOrFail($id);

            if (! $menu->active) {
                // Deactivate all others first
                DailyMenu::where('id', '!=', $id)->update(['active' => false]);
                $menu->update(['active' => true]);
            } else {
                $menu->update(['active' => false]);
            }
        });

        return back()->with('success', 'Estado del menú actualizado.');
    }
}
