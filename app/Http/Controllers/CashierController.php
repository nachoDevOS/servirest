<?php

namespace App\Http\Controllers;

use App\Models\Cashier;
use App\Models\CashierDetail;
use App\Models\CashierDetailCash;
use App\Models\CashierMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CashierController extends Controller
{
    public function index(): Response
    {
        $cashiers = Cashier::with(['user.person'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Cashiers/Index', [
            'cashiers' => $cashiers,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'amountOpening' => 'required|numeric|min:0',
            'cashes'        => 'nullable|array',
            'cashes.*.value'    => 'required_with:cashes|numeric',
            'cashes.*.quantity' => 'required_with:cashes|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $cashier = Cashier::create([
                'user_id'       => Auth::id(),
                'title'         => $request->title,
                'sale'          => $request->sale ?? 0,
                'amountOpening' => $request->amountOpening,
                'observation'   => $request->observation,
                'status'        => 'Abierta',
            ]);

            // Create opening movement
            $movement = CashierMovement::create([
                'cashier_id'  => $cashier->id,
                'amount'      => $request->amountOpening,
                'observation' => 'Apertura de caja',
                'type'        => 'Apertura',
                'status'      => 'Activo',
            ]);

            // Create cashier detail (Apertura)
            $detail = CashierDetail::create([
                'cashier_id'          => $cashier->id,
                'cashierMovement_id'  => $movement->id,
                'type'                => 'Apertura',
                'status'              => 'Activo',
            ]);

            // Store denomination breakdown
            if ($request->cashes && count($request->cashes) > 0) {
                foreach ($request->cashes as $cash) {
                    if ((int) $cash['quantity'] > 0) {
                        CashierDetailCash::create([
                            'cashierDetail_id' => $detail->id,
                            'cash_value'       => $cash['value'],
                            'quantity'         => $cash['quantity'],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('cashiers.index')->with('success', 'Caja abierta correctamente.');
    }

    public function show(int $id): Response
    {
        $cashier = Cashier::with([
            'user.person',
            'movements.details.detailCashes',
            'sales.person',
            'sales.saleDetails.item',
            'expenses.register',
        ])->findOrFail($id);

        $money = $this->getCashierMoneyRaw($cashier->id);

        return Inertia::render('Cashiers/Show', [
            'cashier' => $cashier,
            'money'   => $money,
        ]);
    }

    public function changeStatus(int $id)
    {
        $cashier = Cashier::findOrFail($id);

        $newStatus = $cashier->status === 'Abierta' ? 'Cerrada' : 'Abierta';
        $cashier->update(['status' => $newStatus]);

        return back()->with('success', 'Estado de caja actualizado.');
    }

    public function close(int $id): Response
    {
        $cashier = Cashier::with([
            'movements.details.detailCashes',
            'sales',
            'expenses',
        ])->findOrFail($id);

        $money = $this->getCashierMoneyRaw($cashier->id);

        $amountExpected = $cashier->amountOpening + $money['efectivoNet'];

        return Inertia::render('Cashiers/Close', [
            'cashier'        => $cashier,
            'money'          => $money,
            'amountExpected' => $amountExpected,
        ]);
    }

    public function closeStore(Request $request, int $id)
    {
        $request->validate([
            'amountClosed' => 'required|numeric|min:0',
            'cashes'       => 'nullable|array',
        ]);

        $cashier = Cashier::findOrFail($id);

        DB::transaction(function () use ($request, $cashier) {
            $money = $this->getCashierMoneyRaw($cashier->id);
            $amountExpected = $cashier->amountOpening + $money['efectivoNet'];
            $amountClosed   = (float) $request->amountClosed;
            $difference     = $amountClosed - $amountExpected;

            $cashier->update([
                'amountExpectedClosing' => $amountExpected,
                'amountClosed'          => $amountClosed,
                'amountMissing'         => $difference < 0 ? abs($difference) : 0,
                'amountLeftover'        => $difference > 0 ? $difference : 0,
                'status'                => 'Cerrada',
                'closed_at'             => now(),
                'closeUser_id'          => Auth::id(),
                'observation'           => $request->observation,
            ]);

            // Create closing movement
            $movement = CashierMovement::create([
                'cashier_id'  => $cashier->id,
                'amount'      => $amountClosed,
                'observation' => $request->observation ?? 'Cierre de caja',
                'type'        => 'Cierre',
                'status'      => 'Activo',
            ]);

            // Create cashier detail (Cierre)
            $detail = CashierDetail::create([
                'cashier_id'         => $cashier->id,
                'cashierMovement_id' => $movement->id,
                'type'               => 'Cierre',
                'status'             => 'Activo',
            ]);

            if ($request->cashes && count($request->cashes) > 0) {
                foreach ($request->cashes as $cash) {
                    if ((int) $cash['quantity'] > 0) {
                        CashierDetailCash::create([
                            'cashierDetail_id' => $detail->id,
                            'cash_value'       => $cash['value'],
                            'quantity'         => $cash['quantity'],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('cashiers.index')->with('success', 'Caja cerrada correctamente.');
    }

    public function revertClose(int $id)
    {
        $cashier = Cashier::findOrFail($id);

        $cashier->update([
            'status'                => 'Abierta',
            'amountExpectedClosing' => null,
            'amountClosed'          => null,
            'amountMissing'         => null,
            'amountLeftover'        => null,
            'closed_at'             => null,
            'closeUser_id'          => null,
        ]);

        // Remove the latest Cierre detail and movement
        $lastCloseDetail = CashierDetail::where('cashier_id', $cashier->id)
            ->where('type', 'Cierre')
            ->latest()
            ->first();

        if ($lastCloseDetail) {
            CashierDetailCash::where('cashierDetail_id', $lastCloseDetail->id)->delete();
            if ($lastCloseDetail->cashierMovement_id) {
                CashierMovement::find($lastCloseDetail->cashierMovement_id)?->delete();
            }
            $lastCloseDetail->delete();
        }

        return redirect()->route('cashiers.show', $cashier->id)->with('success', 'Cierre revertido correctamente.');
    }

    public function confirmClose(int $id): Response
    {
        $cashier = Cashier::with(['user.person', 'movements'])->findOrFail($id);

        return Inertia::render('Cashiers/ConfirmClose', [
            'cashier' => $cashier,
        ]);
    }

    public function confirmCloseStore(Request $request, int $id)
    {
        $cashier = Cashier::findOrFail($id);

        $cashier->update(['status' => 'Confirmada']);

        return redirect()->route('cashiers.index')->with('success', 'Caja confirmada correctamente.');
    }

    public function printOpen(int $id)
    {
        $cashier = Cashier::with([
            'user.person',
            'movements.details.detailCashes',
        ])->findOrFail($id);

        return view('print.cashier-open', compact('cashier'));
    }

    public function printClose(int $id)
    {
        $cashier = Cashier::with([
            'user.person',
            'movements.details.detailCashes',
            'sales',
            'expenses',
        ])->findOrFail($id);

        $money = $this->getCashierMoneyRaw($cashier->id);

        return view('print.cashier-close', compact('cashier', 'money'));
    }

    public function destroy(int $id)
    {
        $cashier = Cashier::findOrFail($id);
        $cashier->delete();

        return redirect()->route('cashiers.index')->with('success', 'Caja eliminada.');
    }
}
