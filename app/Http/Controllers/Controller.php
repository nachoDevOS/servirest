<?php

namespace App\Http\Controllers;

use App\Models\Cashier;
use App\Models\SaleTransaction;
use App\Models\ExpenseTransaction;

abstract class Controller
{
    /**
     * Get the currently open cashier for a given user.
     */
    protected function getOpenCashier(int $userId): ?Cashier
    {
        return Cashier::where('user_id', $userId)
            ->where('status', 'Abierta')
            ->whereNull('deleted_at')
            ->latest()
            ->first();
    }

    /**
     * Calculate efectivo and QR totals (in/out) for a cashier.
     *
     * Returns:
     * [
     *   'efectivoIn'  => float,
     *   'efectivoOut' => float,
     *   'efectivoNet' => float,
     *   'qrIn'        => float,
     *   'qrOut'       => float,
     *   'qrNet'       => float,
     *   'totalIn'     => float,
     *   'totalOut'    => float,
     *   'totalNet'    => float,
     * ]
     */
    protected function getCashierMoney(int $cashierId): array
    {
        // Sales transactions (income)
        $salesTransactions = SaleTransaction::whereHas('transaction', function ($q) {
            $q->where('status', '!=', 'Anulado');
        })
        ->whereHas('saleDetail', function ($q) use ($cashierId) {
            // Join via sale
        })
        ->join('sales', 'sale_transactions.sale_id', '=', 'sales.id')
        ->where('sales.cashier_id', $cashierId)
        ->whereNull('sales.deleted_at')
        ->whereNull('sale_transactions.deleted_at')
        ->selectRaw('payment_type, SUM(amount) as total')
        ->groupBy('paymentType')
        ->get()
        ->keyBy('paymentType');

        // Expense transactions (outflow)
        $expenseTransactions = ExpenseTransaction::whereHas('expense', function ($q) use ($cashierId) {
            $q->where('cashier_id', $cashierId)->whereNull('deleted_at');
        })
        ->whereNull('expense_transactions.deleted_at')
        ->selectRaw('paymentType, SUM(amount) as total')
        ->groupBy('paymentType')
        ->get()
        ->keyBy('paymentType');

        $efectivoIn  = (float) optional($salesTransactions->get('Efectivo'))->total;
        $efectivoOut = (float) optional($expenseTransactions->get('Efectivo'))->total;
        $qrIn        = (float) optional($salesTransactions->get('Qr'))->total;
        $qrOut       = (float) optional($expenseTransactions->get('Qr'))->total;

        return [
            'efectivoIn'  => $efectivoIn,
            'efectivoOut' => $efectivoOut,
            'efectivoNet' => $efectivoIn - $efectivoOut,
            'qrIn'        => $qrIn,
            'qrOut'       => $qrOut,
            'qrNet'       => $qrIn - $qrOut,
            'totalIn'     => $efectivoIn + $qrIn,
            'totalOut'    => $efectivoOut + $qrOut,
            'totalNet'    => ($efectivoIn + $qrIn) - ($efectivoOut + $qrOut),
        ];
    }

    /**
     * Calculate cashier money using raw DB queries (more reliable approach).
     */
    protected function getCashierMoneyRaw(int $cashierId): array
    {
        // Sales income by payment type
        $salesIn = \DB::table('sale_transactions')
            ->join('sales', 'sale_transactions.sale_id', '=', 'sales.id')
            ->where('sales.cashier_id', $cashierId)
            ->whereNull('sales.deleted_at')
            ->whereNull('sale_transactions.deleted_at')
            ->selectRaw('sale_transactions.paymentType, SUM(sale_transactions.amount) as total')
            ->groupBy('sale_transactions.paymentType')
            ->get()
            ->keyBy('paymentType');

        // Expenses outflow by payment type
        $expensesOut = \DB::table('expense_transactions')
            ->join('expenses', 'expense_transactions.expense_id', '=', 'expenses.id')
            ->where('expenses.cashier_id', $cashierId)
            ->whereNull('expenses.deleted_at')
            ->whereNull('expense_transactions.deleted_at')
            ->selectRaw('expense_transactions.paymentType, SUM(expense_transactions.amount) as total')
            ->groupBy('expense_transactions.paymentType')
            ->get()
            ->keyBy('paymentType');

        $efectivoIn  = (float) optional($salesIn->get('Efectivo'))->total;
        $efectivoOut = (float) optional($expensesOut->get('Efectivo'))->total;
        $qrIn        = (float) optional($salesIn->get('Qr'))->total;
        $qrOut       = (float) optional($expensesOut->get('Qr'))->total;

        return [
            'efectivoIn'  => $efectivoIn,
            'efectivoOut' => $efectivoOut,
            'efectivoNet' => $efectivoIn - $efectivoOut,
            'qrIn'        => $qrIn,
            'qrOut'       => $qrOut,
            'qrNet'       => $qrIn - $qrOut,
            'totalIn'     => $efectivoIn + $qrIn,
            'totalOut'    => $efectivoOut + $qrOut,
            'totalNet'    => ($efectivoIn + $qrIn) - ($efectivoOut + $qrOut),
        ];
    }
}
