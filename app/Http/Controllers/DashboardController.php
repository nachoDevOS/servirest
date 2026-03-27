<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Person;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SaleTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $today = now()->toDateString();

        // Today's sales totals
        $todaySalesTotal = Sale::whereDate('created_at', $today)
            ->whereNull('deleted_at')
            ->where('status', '!=', 'Anulado')
            ->sum('amount');

        $todaySalesCount = Sale::whereDate('created_at', $today)
            ->whereNull('deleted_at')
            ->where('status', '!=', 'Anulado')
            ->count();

        // Top 5 products today
        $topProducts = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('items', 'sale_details.item_id', '=', 'items.id')
            ->whereDate('sales.created_at', $today)
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_details.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->selectRaw('items.id, items.name, SUM(sale_details.quantity) as total_quantity, SUM(sale_details.amount) as total_amount')
            ->groupBy('items.id', 'items.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        // Last 7 days chart data
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo)->toDateString();
            $total = Sale::whereDate('created_at', $date)
                ->whereNull('deleted_at')
                ->where('status', '!=', 'Anulado')
                ->sum('amount');
            return [
                'date'  => $date,
                'label' => now()->subDays($daysAgo)->format('D d'),
                'total' => (float) $total,
            ];
        });

        // Monthly comparison (current vs previous month)
        $currentMonthTotal = Sale::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->whereNull('deleted_at')
            ->where('status', '!=', 'Anulado')
            ->sum('amount');

        $previousMonth = now()->subMonth();
        $previousMonthTotal = Sale::whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->whereNull('deleted_at')
            ->where('status', '!=', 'Anulado')
            ->sum('amount');

        // Payment breakdown (today)
        $paymentBreakdown = SaleTransaction::join('sales', 'sale_transactions.sale_id', '=', 'sales.id')
            ->whereDate('sales.created_at', $today)
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_transactions.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->selectRaw('sale_transactions.paymentType, SUM(sale_transactions.amount) as total')
            ->groupBy('sale_transactions.paymentType')
            ->get();

        // Sales by category (today)
        $salesByCategory = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('items', 'sale_details.item_id', '=', 'items.id')
            ->join('categories', 'items.category_id', '=', 'categories.id')
            ->whereDate('sales.created_at', $today)
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_details.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->selectRaw('categories.id, categories.name, SUM(sale_details.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Birthdays today
        $birthdays = Person::whereMonth('birth_date', now()->month)
            ->whereDay('birth_date', now()->day)
            ->whereNull('deleted_at')
            ->select('id', 'first_name', 'paternal_surname', 'maternal_surname', 'birth_date', 'phone')
            ->get();

        return Inertia::render('Dashboard/Index', [
            'todaySalesTotal'    => (float) $todaySalesTotal,
            'todaySalesCount'    => $todaySalesCount,
            'topProducts'        => $topProducts,
            'last7Days'          => $last7Days,
            'monthlyComparison'  => [
                'current'  => (float) $currentMonthTotal,
                'previous' => (float) $previousMonthTotal,
                'label'    => now()->format('F Y'),
            ],
            'paymentBreakdown'   => $paymentBreakdown,
            'salesByCategory'    => $salesByCategory,
            'birthdays'          => $birthdays,
        ]);
    }

    public function data(Request $request, string $type)
    {
        return match ($type) {
            'sales-today' => response()->json([
                'total' => Sale::whereDate('created_at', now()->toDateString())
                    ->whereNull('deleted_at')
                    ->where('status', '!=', 'Anulado')
                    ->sum('amount'),
            ]),
            default => response()->json(['error' => 'Unknown type'], 400),
        };
    }
}
