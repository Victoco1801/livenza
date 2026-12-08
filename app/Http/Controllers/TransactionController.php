<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Property;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['property', 'client', 'agent'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        // Buscamos la propiedad si viene el ID por la URL
        $property = Property::findOrFail($request->property);
        $clients = $this->getTransactionClients();
        $contractNumbers = $this->getContractNumbers();
        $generatedContractNumber = $this->resolveContractNumber(old('start_date', now()->format('Y-m-d')));

        return view('transactions.create', compact('property', 'clients', 'contractNumbers', 'generatedContractNumber'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTransaction($request);
        $validated['contract_number'] = $this->resolveContractNumber($validated['start_date']);

        try {
            DB::transaction(function () use ($validated) {
                $transaction = Transaction::create($validated + [
                    'user_id' => Auth::id(),
                ]);

                $this->syncPropertyStatus($transaction);
            });

            return redirect()->route('transactions.index')->with('success', '¡Negocio cerrado con éxito!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['property', 'client', 'agent']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load(['property', 'client', 'agent']);
        $property = $transaction->property;
        $clients = $this->getTransactionClients();
        $contractNumbers = $this->getContractNumbers($transaction);
        $generatedContractNumber = $this->resolveContractNumber(old('start_date', Carbon::parse($transaction->start_date)->format('Y-m-d')), $transaction);

        return view('transactions.edit', compact('transaction', 'property', 'clients', 'contractNumbers', 'generatedContractNumber'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $this->validateTransaction($request, $transaction);
        $validated['contract_number'] = $this->resolveContractNumber($validated['start_date'], $transaction);
        $originalPropertyId = $transaction->property_id;

        try {
            DB::transaction(function () use ($transaction, $validated, $originalPropertyId) {
                $transaction->update($validated);

                if ($originalPropertyId !== $transaction->property_id) {
                    $this->refreshPropertyStatus($originalPropertyId);
                }

                $this->syncPropertyStatus($transaction->fresh());
            });

            return redirect()->route('transactions.show', $transaction)->with('success', 'Transacción actualizada.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction)
    {
        $propertyId = $transaction->property_id;

        try {
            DB::transaction(function () use ($transaction, $propertyId) {
                $transaction->delete();
                $this->refreshPropertyStatus($propertyId);
            });

            return redirect()->route('transactions.index')->with('success', 'Transacción eliminada correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    private function getTransactionClients()
    {
        return Client::select('id', 'name', 'email', 'phone', 'id_type', 'id_number')->get();
    }

    private function validateTransaction(Request $request, ?Transaction $transaction = null): array
    {
        $validated = $request->validate([
            'property_id'      => 'required|exists:properties,id',
            'client_id'        => 'required|exists:clients,id',
            'transaction_type' => 'required|in:sale,rent',
            'amount'           => 'required|numeric|min:0',
            'contract_number'  => 'nullable|string|max:255',
            'start_date'       => 'required|date',
            'end_date'         => 'nullable|date|after_or_equal:start_date|required_if:transaction_type,rent',
            'status'           => 'required|in:pending,completed,cancelled',
            'commission'       => 'nullable|numeric|min:0|max:100',
            'notes'            => 'nullable|string',
        ]);

        if ($validated['transaction_type'] === 'sale') {
            $validated['end_date'] = null;
        }

        return $validated;
    }

    private function getContractNumbers(?Transaction $transaction = null)
    {
        return Transaction::withTrashed()
            ->when($transaction, function ($query) use ($transaction) {
                $query->where('id', '!=', $transaction->id);
            })
            ->whereNotNull('contract_number')
            ->pluck('contract_number')
            ->values();
    }

    private function resolveContractNumber(string $date, ?Transaction $transaction = null): string
    {
        $prefix = Carbon::parse($date)->format('Ymd');
        $currentContract = $transaction?->contract_number;
        $currentStartDate = $transaction?->start_date ? Carbon::parse($transaction->start_date)->format('Y-m-d') : null;

        if (
            $transaction
            && $currentContract
            && $currentStartDate === Carbon::parse($date)->format('Y-m-d')
            && preg_match('/^' . preg_quote($prefix, '/') . '\\d+$/', $currentContract)
        ) {
            return $currentContract;
        }

        $maxSequence = Transaction::withTrashed()
            ->when($transaction, function ($query) use ($transaction) {
                $query->where('id', '!=', $transaction->id);
            })
            ->where('contract_number', 'like', $prefix . '%')
            ->pluck('contract_number')
            ->map(function ($contractNumber) use ($prefix) {
                $suffix = substr((string) $contractNumber, strlen($prefix));
                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        return $prefix . str_pad((string) ($maxSequence + 1), 2, '0', STR_PAD_LEFT);
    }

    private function syncPropertyStatus(Transaction $transaction): void
    {
        $property = Property::find($transaction->property_id);

        if (! $property) {
            return;
        }

        $property->update(['property_status' => $this->resolvePropertyStatusFromTransaction($transaction)]);
    }

    private function refreshPropertyStatus(?int $propertyId): void
    {
        if (! $propertyId) {
            return;
        }

        $property = Property::find($propertyId);

        if (! $property) {
            return;
        }

        $latestTransaction = Transaction::where('property_id', $propertyId)
            ->latest('start_date')
            ->latest('id')
            ->first();

        $property->update([
            'property_status' => $latestTransaction
                ? $this->resolvePropertyStatusFromTransaction($latestTransaction)
                : 'available',
        ]);
    }

    private function resolvePropertyStatusFromTransaction(Transaction $transaction): string
    {
        return match ($transaction->status) {
            'completed' => $transaction->transaction_type === 'sale' ? 'sold' : 'rented',
            'pending' => 'reserved',
            default => 'available',
        };
    }
}