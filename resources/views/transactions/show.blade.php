@extends('layouts.admin')

@section('content')
<div class="livenza-page-header">
    <div>
        <h1 class="livenza-page-title">Detalle de Transacción</h1>
        <p class="livenza-page-subtitle">Consulta el comprobante comercial con la presentación administrativa de Livenza.</p>
    </div>

</div>

<div class="livenza-transaction-show-shell">
    <div class="livenza-transaction-screen-view">
        <section class="livenza-transaction-show-hero">
            <p class="livenza-transaction-show-hero__eyebrow">Comprobante de Transacción</p>
            <h2 class="livenza-transaction-show-hero__amount">${{ number_format($transaction->amount, 2) }}</h2>
            <div class="livenza-transaction-show-hero__badges">
                <span class="livenza-role-badge {{ $transaction->transaction_type === 'sale' ? '' : 'is-admin' }}">
                    {{ $transaction->transaction_type === 'sale' ? 'Venta' : 'Alquiler' }}
                </span>
                <span class="livenza-status-badge {{ $transaction->status === 'completed' ? 'is-active' : ($transaction->status === 'pending' ? 'is-blocked' : 'is-inactive') }}">
                    {{ $transaction->status === 'completed' ? 'Completada' : ($transaction->status === 'pending' ? 'Pendiente' : 'Cancelada') }}
                </span>
            </div>
            <p class="livenza-transaction-show-hero__contract">Contrato: {{ $transaction->contract_number ?: 'Sin contrato registrado' }}</p>
        </section>

        <section class="livenza-transaction-show-grid">
            <article class="livenza-transaction-show-card">
                <h3>Resumen Comercial</h3>
                <div class="livenza-transaction-show-list">
                    <div>
                        <span>Propiedad</span>
                        <strong>{{ $transaction->property?->title ?? 'Propiedad no disponible' }}</strong>
                    </div>
                    <div>
                        <span>Cliente</span>
                        <strong>{{ $transaction->client?->name ?? 'Cliente no disponible' }}</strong>
                    </div>
                    <div>
                        <span>Documento</span>
                        <strong>{{ $transaction->client?->formatted_document ?: ($transaction->client?->id_number ?: 'Sin documento') }}</strong>
                    </div>
                    <div>
                        <span>Agente Responsable</span>
                        <strong>{{ $transaction->agent?->name ?? 'Sin agente asignado' }}</strong>
                    </div>
                </div>
            </article>

            <article class="livenza-transaction-show-card">
                <h3>Fechas y Cierre</h3>
                <div class="livenza-transaction-show-list">
                    <div>
                        <span>Fecha principal</span>
                        <strong>{{ \Carbon\Carbon::parse($transaction->start_date)->format('d/m/Y') }}</strong>
                    </div>
                    <div>
                        <span>Fecha de finalización</span>
                        <strong>{{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('d/m/Y') : 'No aplica' }}</strong>
                    </div>
                    <div>
                        <span>Comisión</span>
                        <strong>{{ $transaction->commission !== null ? number_format($transaction->commission, 2) . '%' : 'No registrada' }}</strong>
                    </div>
                    <div>
                        <span>Monto final</span>
                        <strong>${{ number_format($transaction->amount, 2) }}</strong>
                    </div>
                </div>
            </article>

            <article class="livenza-transaction-show-card livenza-transaction-show-card--full">
                <h3>Notas</h3>
                <p class="livenza-transaction-show-notes">{{ $transaction->notes ?: 'Esta transacción no tiene observaciones registradas.' }}</p>
            </article>
        </section>
<br><br>
         <div class="panel-form-actions livenza-transaction-show-actions">
        <a href="{{ route('transactions.index') }}" class="action-cancel">Volver</a>
        <a href="{{ route('transactions.edit', $transaction) }}" class="livenza-text-action" title="Editar transacción" aria-label="Editar transacción">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" data-livenza-confirm="delete" data-confirm-title="Eliminar transacción" data-confirm-text="Se eliminará la transacción del contrato {{ $transaction->contract_number ?: 'sin número' }}. Esta acción no se puede deshacer." data-confirm-button="Sí, eliminar transacción">
            @csrf
            @method('DELETE')
            <button type="submit" class="livenza-delete-action" title="Eliminar transacción" aria-label="Eliminar transacción">
                <i class="fa-solid fa-trash"></i>
            </button>
        </form>
        <button type="button" onclick="window.print()" class="action-submit">Imprimir Recibo</button>
    </div>
    </div>

    <section class="livenza-receipt">
        <header class="livenza-receipt__header">
            <div class="livenza-receipt__brand">
                <img src="{{ asset('logo/livenza_negro.png') }}" alt="Livenza" class="livenza-receipt__logo">
            </div>
            <div class="livenza-receipt__doc-info">
                <h1 class="livenza-receipt__doc-title">COMPROBANTE DE TRANSACCION</h1>
                <p class="livenza-receipt__ref">NRO. DE CONTRATO: <span>{{ $transaction->contract_number ?? 'N/A' }}</span></p>
                <p class="livenza-receipt__date">Generado el: {{ now()->format('d/m/Y h:i A') }}</p>
            </div>
        </header>

        <div class="livenza-receipt__summary-grid">
            <div class="livenza-receipt__card">
                <h4>Detalles de Operacion</h4>
                <div class="livenza-receipt__detail-grid">
                    @if($transaction->transaction_type === 'rent')
                        <div class="livenza-receipt__detail-row">
                            <span>Fecha de Inicio</span>
                            <strong>{{ \Carbon\Carbon::parse($transaction->start_date)->format('d/m/Y') }}</strong>
                        </div>
                        <div class="livenza-receipt__detail-row">
                            <span>Fecha de Finalizacion</span>
                            <strong>{{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('d/m/Y') : 'No aplica' }}</strong>
                        </div>
                    @else
                        <div class="livenza-receipt__detail-row">
                            <span>Fecha</span>
                            <strong>{{ \Carbon\Carbon::parse($transaction->start_date)->format('d/m/Y') }}</strong>
                        </div>
                    @endif
                    <div class="livenza-receipt__detail-row">
                        <span>Tipo</span>
                        <strong><span class="badge">{{ $transaction->transaction_type === 'sale' ? 'Venta' : 'Alquiler' }}</span></strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Estado</span>
                        <strong>{{ $transaction->status === 'completed' ? 'Completada' : ($transaction->status === 'pending' ? 'Pendiente' : 'Cancelada') }}</strong>
                    </div>
                </div>
            </div>
            <div class="livenza-receipt__card">
                <h4>Datos del Cliente</h4>
                <div class="livenza-receipt__detail-grid">
                    <div class="livenza-receipt__detail-row">
                        <span>Cliente</span>
                        <strong>{{ $transaction->client?->name ?? 'N/D' }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>ID/Doc</span>
                        <strong>{{ $transaction->client?->formatted_document ?: ($transaction->client?->id_number ?? 'N/D') }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Telefono</span>
                        <strong>{{ $transaction->client?->phone ?? 'N/D' }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Correo</span>
                        <strong>{{ $transaction->client?->email ?? 'N/D' }}</strong>
                    </div>
                </div>
            </div>
            <div class="livenza-receipt__card">
                <h4>Datos de la Propiedad</h4>
                <div class="livenza-receipt__detail-grid">
                    <div class="livenza-receipt__detail-row">
                        <span>Propiedad</span>
                        <strong>{{ $transaction->property?->title ?? 'N/D' }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Ubicacion</span>
                        <strong>
                            {{ $transaction->property?->address ?? 'Sin direccion' }}
                            @if($transaction->property?->city || $transaction->property?->state)
                                <br>{{ collect([$transaction->property?->city, $transaction->property?->state])->filter()->implode(', ') }}
                            @endif
                        </strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Categoria</span>
                        <strong>{{ $transaction->property?->category?->name ?? 'No especificada' }}</strong>
                    </div>
                </div>
            </div>
            <div class="livenza-receipt__card">
                <h4>Datos del Agente</h4>
                <div class="livenza-receipt__detail-grid">
                    <div class="livenza-receipt__detail-row">
                        <span>Nombre</span>
                        <strong>{{ $transaction->agent?->name ?? 'N/D' }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Cedula</span>
                        <strong>{{ $transaction->agent?->formatted_document ?: ($transaction->agent?->id_number ?? 'N/D') }}</strong>
                    </div>
                    <div class="livenza-receipt__detail-row">
                        <span>Correo</span>
                        <strong>{{ $transaction->agent?->email ?? 'N/D' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="livenza-receipt__amount-banner">
            <div class="amount-label">MONTO TOTAL DE OPERACION</div>
            <div class="amount-value">${{ number_format($transaction->amount, 2) }}</div>
        </div>

        <div class="livenza-receipt__notes">
            <h5>Observaciones</h5>
            <div class="notes-content">
                {{ $transaction->notes ?: 'Documento generado como constancia administrativa oficial de la operacion inmobiliaria.' }}
            </div>
        </div>
        <br>
        <br>
        <br>
        <br><br>

        <footer class="livenza-receipt__footer">
            <div class="signature">
                <div class="signature-line"></div>
                <p>{{ $transaction->agent?->name ? 'Agente: ' . $transaction->agent->name : 'Firma del Agente' }}</p>
            </div>
            <div class="signature">
                <div class="signature-line"></div>
                <p>{{ $transaction->client?->name ? 'Cliente: ' . $transaction->client->name : 'Firma del Cliente' }}</p>
            </div>
        </footer>
    </section>
</div>
@endsection