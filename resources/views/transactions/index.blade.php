@extends('layouts.admin')

@section('content')
<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Libro de Ventas y Alquileres</h1>
        <p class="livenza-page-subtitle">Consulta el histórico de transacciones cerradas con el formato visual de Livenza.</p>
    </div>
</div>

<div class="livenza-table-card">
    <div class="livenza-table-scroll">
    <table class="livenza-table livenza-transactions-table">
        <thead>
            <tr>
                <th class="px-6 py-4">Propiedad</th>
                <th class="px-6 py-4">Cliente</th>
                <th class="px-6 py-4">
                    <div class="livenza-transaction-column-heading">
                        <span>Tipo</span>
                        <span>Fecha</span>
                    </div>
                </th>
                <th class="px-6 py-4">Estado</th>
                <th class="px-6 py-4 text-right">Monto Final</th>
                <th class="px-6 py-4 text-right">Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td>
                    <div class="livenza-transaction-primary">
                        <span class="livenza-transaction-title">{{ $trx->property?->title ?? 'Propiedad no disponible' }}</span>
                        <span class="livenza-transaction-meta">Contrato: {{ $trx->contract_number ?: 'Sin contrato' }}</span>
                    </div>
                </td>
                <td>
                    <div class="livenza-transaction-primary">
                        <span class="livenza-transaction-title">{{ $trx->client?->name ?? 'Cliente no disponible' }}</span>
                        <span class="livenza-transaction-meta">{{ $trx->client?->formatted_document ?: ($trx->client?->id_number ?: 'Sin documento') }}</span>
                    </div>
                </td>
                <td>
                    <div class="livenza-transaction-type-date">
                        <div class="livenza-transaction-type-date__type">
                            <span class="livenza-role-badge {{ $trx->transaction_type === 'sale' ? '' : 'is-admin' }}">
                                {{ $trx->transaction_type == 'sale' ? 'Venta' : 'Alquiler' }}
                            </span>
                        </div>
                        <div class="livenza-transaction-date">
                            <span>{{ \Carbon\Carbon::parse($trx->start_date)->format('d M, Y') }}</span>
                            @if($trx->end_date)
                                <span>{{ \Carbon\Carbon::parse($trx->end_date)->format('d M, Y') }}</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td>
                    <span class="livenza-status-badge {{ $trx->status === 'completed' ? 'is-active' : ($trx->status === 'pending' ? 'is-blocked' : 'is-inactive') }}">
                        {{ $trx->status === 'completed' ? 'Completada' : ($trx->status === 'pending' ? 'Pendiente' : 'Cancelada') }}
                    </span>
                </td>
                <td class="text-right">
                    <span class="livenza-transaction-amount">${{ number_format($trx->amount, 2) }}</span>
                    @if($trx->commission)
                        <span class="livenza-transaction-meta livenza-transaction-meta--amount">Comisión: {{ number_format($trx->commission, 2) }}%</span>
                    @endif
                </td>
                <td>
                    <div class="livenza-table-actions">
                        <a href="{{ route('transactions.show', $trx) }}" class="livenza-status-action is-enable" title="Ver transacción" aria-label="Ver transacción">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('transactions.edit', $trx) }}" class="livenza-status-action is-warning" title="Editar transacción" aria-label="Editar transacción">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar transacción" data-confirm-text="Se eliminará la transacción del contrato {{ $trx->contract_number ?: 'sin número' }}. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar transacción">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="livenza-delete-action" title="Eliminar transacción" aria-label="Eliminar transacción">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="livenza-table-empty-state">
                        <p>No hay transacciones registradas todavía.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection