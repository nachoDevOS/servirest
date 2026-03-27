<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Inertia\Inertia;
use Inertia\Response;

class KitchenBoardController extends Controller
{
    public function index(): Response
    {
        $pendingSales = Sale::with([
            'saleDetails.item.category',
            'restaurantTable',
            'person',
        ])
        ->whereIn('status', ['Pedido', 'En preparación'])
        ->whereNull('deleted_at')
        ->orderBy('created_at')
        ->get();

        $pending    = $pendingSales->where('status', 'Pedido')->values();
        $inProgress = $pendingSales->where('status', 'En preparación')->values();

        return Inertia::render('Boards/Kitchen', [
            'pending'    => $pending,
            'inProgress' => $inProgress,
        ]);
    }
}
