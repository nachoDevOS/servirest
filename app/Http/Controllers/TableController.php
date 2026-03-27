<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TableController extends Controller
{
    public function index(): Response
    {
        $tables = RestaurantTable::orderBy('number')->get();

        return Inertia::render('Tables/Index', [
            'tables' => $tables,
        ]);
    }

    public function list()
    {
        $tables = RestaurantTable::where('active', true)
            ->orderBy('number')
            ->get(['id', 'name', 'number', 'capacity', 'token']);

        return response()->json($tables);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'number'   => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
        ]);

        RestaurantTable::create([
            'name'     => $request->name,
            'number'   => $request->number,
            'capacity' => $request->capacity,
            'active'   => true,
            'token'    => RestaurantTable::generateToken(),
        ]);

        return redirect()->route('tables.index')->with('success', 'Mesa creada correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'number'   => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
            'active'   => 'boolean',
        ]);

        $table = RestaurantTable::findOrFail($id);

        $table->update([
            'name'     => $request->name,
            'number'   => $request->number,
            'capacity' => $request->capacity,
            'active'   => $request->boolean('active', $table->active),
        ]);

        return redirect()->route('tables.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $table->delete();

        return redirect()->route('tables.index')->with('success', 'Mesa eliminada correctamente.');
    }

    public function qrPrint(int $id)
    {
        $table = RestaurantTable::findOrFail($id);

        return view('print.table-qr', compact('table'));
    }
}
