<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\DailyMenuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KitchenBoardController;
use App\Http\Controllers\MenuDisplayController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TableOrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────

Route::get('/', fn () => redirect('/dashboard'));

// Table ordering (public, accessed via QR code)
Route::get('/mesa/{token}', [TableOrderController::class, 'show'])->name('table.order.show');
Route::post('/mesa/{token}/order', [TableOrderController::class, 'store'])->name('table.order.store');

// Public menu display (e.g. TV screen)
Route::get('/menu-display', [MenuDisplayController::class, 'index'])->name('menu.display');

// ─── Auth Routes ──────────────────────────────────────────────────────────────

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Protected Routes ─────────────────────────────────────────────────────────

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard-data/{type}', [DashboardController::class, 'data'])->name('dashboard.data');

    // ── Cashiers ───────────────────────────────────────────────────────────────
    Route::resource('cashiers', CashierController::class)->except(['edit']);
    Route::post('cashiers/{id}/change-status', [CashierController::class, 'changeStatus'])->name('cashiers.changeStatus');
    Route::get('cashiers/{id}/close', [CashierController::class, 'close'])->name('cashiers.close');
    Route::post('cashiers/{id}/close', [CashierController::class, 'closeStore'])->name('cashiers.closeStore');
    Route::post('cashiers/{id}/close/revert', [CashierController::class, 'revertClose'])->name('cashiers.revertClose');
    Route::get('cashiers/{id}/confirm-close', [CashierController::class, 'confirmClose'])->name('cashiers.confirmClose');
    Route::post('cashiers/{id}/confirm-close', [CashierController::class, 'confirmCloseStore'])->name('cashiers.confirmCloseStore');
    Route::get('cashiers/{id}/print/open', [CashierController::class, 'printOpen'])->name('cashiers.printOpen');
    Route::get('cashiers/{id}/print/close', [CashierController::class, 'printClose'])->name('cashiers.printClose');

    // ── Sales ──────────────────────────────────────────────────────────────────
    // Note: named routes for ticket/comanda must come BEFORE the resource to avoid
    // conflict with the {sale} wildcard
    Route::get('sales/ticket/{id}', [SaleController::class, 'ticket'])->name('sales.ticket');
    Route::get('sales/comanda/{id}', [SaleController::class, 'comanda'])->name('sales.comanda');
    Route::resource('sales', SaleController::class);
    Route::get('sales/{id}/status', [SaleController::class, 'saleSuccess'])->name('sales.saleSuccess');

    // ── Items ──────────────────────────────────────────────────────────────────
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::post('items', [ItemController::class, 'store'])->name('items.store');
    Route::put('items/{id}', [ItemController::class, 'update'])->name('items.update');
    Route::get('items/{id}/sales-history', [ItemController::class, 'salesHistoryList'])->name('items.salesHistory');
    Route::post('items/{id}/stock', [ItemController::class, 'storeStock'])->name('items.storeStock');
    Route::delete('items/{id}/stock/{stockId}', [ItemController::class, 'destroyStock'])->name('items.destroyStock');
    Route::get('items/{id}', [ItemController::class, 'show'])->name('items.show');

    // ── People ─────────────────────────────────────────────────────────────────
    Route::get('people', [PersonController::class, 'index'])->name('people.index');
    Route::get('people/list', [PersonController::class, 'list'])->name('people.list');
    Route::post('people', [PersonController::class, 'store'])->name('people.store');
    Route::put('people/{id}', [PersonController::class, 'update'])->name('people.update');

    // ── Expenses ───────────────────────────────────────────────────────────────
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // ── Tables ─────────────────────────────────────────────────────────────────
    Route::get('tables', [TableController::class, 'index'])->name('tables.index');
    Route::get('tables/list', [TableController::class, 'list'])->name('tables.list');
    Route::post('tables', [TableController::class, 'store'])->name('tables.store');
    Route::put('tables/{id}', [TableController::class, 'update'])->name('tables.update');
    Route::delete('tables/{id}', [TableController::class, 'destroy'])->name('tables.destroy');
    Route::get('tables/{id}/qr', [TableController::class, 'qrPrint'])->name('tables.qr');

    // ── Daily Menus ────────────────────────────────────────────────────────────
    Route::resource('daily-menus', DailyMenuController::class);
    Route::post('daily-menus/{id}/toggle-active', [DailyMenuController::class, 'toggleActive'])->name('daily-menus.toggleActive');

    // ── Users ──────────────────────────────────────────────────────────────────
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // ── Reports ────────────────────────────────────────────────────────────────
    Route::prefix('reports')->group(function () {
        Route::get('sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('stock', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('income', [ReportController::class, 'income'])->name('reports.income');
        Route::get('expenses', [ReportController::class, 'expenses'])->name('reports.expenses');
        Route::get('top-products', [ReportController::class, 'topProducts'])->name('reports.topProducts');
        Route::get('cashier-closings', [ReportController::class, 'cashierClosings'])->name('reports.cashierClosings');
        Route::get('sales-by-category', [ReportController::class, 'salesByCategory'])->name('reports.salesByCategory');
        Route::get('payment-methods', [ReportController::class, 'paymentMethods'])->name('reports.paymentMethods');
    });

    // ── Ajax ───────────────────────────────────────────────────────────────────
    Route::get('ajax/people', [AjaxController::class, 'personList'])->name('ajax.people.list');
    Route::post('ajax/people', [AjaxController::class, 'personStore'])->name('ajax.people.store');

    // ── Kitchen Board ──────────────────────────────────────────────────────────
    Route::get('boards/kitchen', [KitchenBoardController::class, 'index'])->name('boards.kitchen');
});
