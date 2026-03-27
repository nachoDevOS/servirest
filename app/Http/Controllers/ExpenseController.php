<?php

namespace App\Http\Controllers;

use App\Models\Cashier;
use App\Models\Expense;
use App\Models\ExpenseTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cashier_id'  => 'required|integer|exists:cashiers,id',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:1',
            'amount'      => 'required|numeric|min:0',
            'observation' => 'required|string|max:500',
            'paymentType' => 'required|in:Efectivo,Qr',
        ]);

        DB::transaction(function () use ($request) {
            $expense = Expense::create([
                'cashier_id'  => $request->cashier_id,
                'price'       => $request->price,
                'quantity'    => $request->quantity,
                'amount'      => $request->amount,
                'observation' => $request->observation,
            ]);

            $transaction = Transaction::create(['status' => 'Activo']);

            ExpenseTransaction::create([
                'transaction_id' => $transaction->id,
                'expense_id'     => $expense->id,
                'type'           => 'Salida',
                'cashier_id'     => $request->cashier_id,
                'paymentType'    => $request->paymentType,
                'amount'         => $request->amount,
                'observation'    => $request->observation,
                'status'         => 'Activo',
            ]);
        });

        return back()->with('success', 'Gasto registrado correctamente.');
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            $expense = Expense::with('expenseTransactions.transaction')->findOrFail($id);

            // Delete expense transactions and their transactions
            foreach ($expense->expenseTransactions as $et) {
                if ($et->transaction) {
                    $et->transaction->update(['status' => 'Anulado']);
                }
                $et->delete();
            }

            $expense->delete();
        });

        return back()->with('success', 'Gasto eliminado correctamente.');
    }
}
