<?php

namespace App\Http\Controllers;

use App\Models\Cashier;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SaleTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    private function getDateRange(Request $request): array
    {
        return [
            'from' => $request->get('from', now()->startOfMonth()->toDateString()),
            'to'   => $request->get('to', now()->toDateString()),
        ];
    }

    public function sales(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $sales = Sale::with(['person', 'register', 'saleDetails.item', 'saleTransactions'])
            ->whereNull('deleted_at')
            ->whereDate('created_at', '>=', $range['from'])
            ->whereDate('created_at', '<=', $range['to'])
            ->latest()
            ->get();

        $summary = [
            'total'   => $sales->where('status', '!=', 'Anulado')->sum('amount'),
            'count'   => $sales->where('status', '!=', 'Anulado')->count(),
            'anulado' => $sales->where('status', 'Anulado')->count(),
        ];

        return Inertia::render('Reports/Sales', [
            'sales'   => $sales,
            'summary' => $summary,
            'range'   => $range,
        ]);
    }

    public function stock(Request $request): Response
    {
        $items = Item::with(['category', 'itemStocks' => function ($q) {
            $q->whereNull('deleted_at')->orderBy('expirationDate');
        }])
        ->whereNull('deleted_at')
        ->where('status', 1)
        ->get()
        ->map(function ($item) {
            $item->totalStock = $item->itemStocks->sum('stock');
            return $item;
        });

        return Inertia::render('Reports/Stock', [
            'items' => $items,
        ]);
    }

    public function income(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $transactions = SaleTransaction::join('sales', 'sale_transactions.sale_id', '=', 'sales.id')
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_transactions.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->whereDate('sales.created_at', '>=', $range['from'])
            ->whereDate('sales.created_at', '<=', $range['to'])
            ->selectRaw('
                sale_transactions.paymentType,
                SUM(sale_transactions.amount) as total,
                COUNT(DISTINCT sales.id) as sale_count
            ')
            ->groupBy('sale_transactions.paymentType')
            ->get();

        $daily = Sale::whereNull('deleted_at')
            ->where('status', '!=', 'Anulado')
            ->whereDate('created_at', '>=', $range['from'])
            ->whereDate('created_at', '<=', $range['to'])
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return Inertia::render('Reports/Income', [
            'transactions' => $transactions,
            'daily'        => $daily,
            'range'        => $range,
            'grandTotal'   => $transactions->sum('total'),
        ]);
    }

    public function expenses(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $expenses = Expense::with(['cashier', 'register', 'expenseTransactions'])
            ->whereNull('deleted_at')
            ->whereDate('created_at', '>=', $range['from'])
            ->whereDate('created_at', '<=', $range['to'])
            ->latest()
            ->get();

        $summary = [
            'total' => $expenses->sum('amount'),
            'count' => $expenses->count(),
        ];

        return Inertia::render('Reports/Expenses', [
            'expenses' => $expenses,
            'summary'  => $summary,
            'range'    => $range,
        ]);
    }

    public function topProducts(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $products = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('items', 'sale_details.item_id', '=', 'items.id')
            ->join('categories', 'items.category_id', '=', 'categories.id')
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_details.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->whereDate('sales.created_at', '>=', $range['from'])
            ->whereDate('sales.created_at', '<=', $range['to'])
            ->selectRaw('
                items.id,
                items.name,
                categories.name as category,
                SUM(sale_details.quantity) as total_quantity,
                SUM(sale_details.amount) as total_amount
            ')
            ->groupBy('items.id', 'items.name', 'categories.name')
            ->orderByDesc('total_quantity')
            ->limit(20)
            ->get();

        return Inertia::render('Reports/TopProducts', [
            'products' => $products,
            'range'    => $range,
        ]);
    }

    public function cashierClosings(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $cashiers = Cashier::with(['user.person'])
            ->whereIn('status', ['Cerrada', 'Confirmada'])
            ->whereDate('created_at', '>=', $range['from'])
            ->whereDate('created_at', '<=', $range['to'])
            ->latest()
            ->get()
            ->map(function ($cashier) {
                $money = $this->getCashierMoneyRaw($cashier->id);
                $cashier->money = $money;
                return $cashier;
            });

        return Inertia::render('Reports/CashierClosings', [
            'cashiers' => $cashiers,
            'range'    => $range,
        ]);
    }

    public function salesByCategory(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $categories = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('items', 'sale_details.item_id', '=', 'items.id')
            ->join('categories', 'items.category_id', '=', 'categories.id')
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_details.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->whereDate('sales.created_at', '>=', $range['from'])
            ->whereDate('sales.created_at', '<=', $range['to'])
            ->selectRaw('
                categories.id,
                categories.name,
                SUM(sale_details.quantity) as total_quantity,
                SUM(sale_details.amount) as total_amount
            ')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_amount')
            ->get();

        return Inertia::render('Reports/SalesByCategory', [
            'categories' => $categories,
            'range'      => $range,
            'grandTotal' => $categories->sum('total_amount'),
        ]);
    }

    public function paymentMethods(Request $request): Response
    {
        $range = $this->getDateRange($request);

        $methods = SaleTransaction::join('sales', 'sale_transactions.sale_id', '=', 'sales.id')
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_transactions.deleted_at')
            ->where('sales.status', '!=', 'Anulado')
            ->whereDate('sales.created_at', '>=', $range['from'])
            ->whereDate('sales.created_at', '<=', $range['to'])
            ->selectRaw('
                sale_transactions.paymentType,
                SUM(sale_transactions.amount) as total,
                COUNT(DISTINCT sales.id) as sale_count
            ')
            ->groupBy('sale_transactions.paymentType')
            ->get();

        return Inertia::render('Reports/PaymentMethods', [
            'methods'    => $methods,
            'range'      => $range,
            'grandTotal' => $methods->sum('total'),
        ]);
    }
}
