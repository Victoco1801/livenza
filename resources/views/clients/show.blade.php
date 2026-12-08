@extends('layouts.admin')

@section('content')
<div class="livenza-profile-shell is-compact">
    <div class="livenza-profile-header">
        <div>
            <h1 class="livenza-profile-title">Detalle del Cliente</h1>
            <p class="livenza-profile-subtitle">Consulta la ficha completa del cliente y su actividad comercial en Livenza.</p>
        </div>
        <div class="livenza-table-actions">
            <a href="{{ route('clients.edit', $client) }}" class="livenza-text-action" title="Editar cliente" aria-label="Editar cliente">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <a href="{{ route('clients.index') }}" class="livenza-action-button">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Volver al Directorio</span>
            </a>
        </div>
    </div>

    <div class="livenza-profile-card">
        <div class="livenza-profile-cover"></div>

        <div class="livenza-profile-body">
            <div class="livenza-profile-summary">
                <div class="livenza-profile-avatar">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <div class="livenza-profile-badges">
                    <span class="livenza-profile-badge is-role">
                        {{ $client->client_type === 'buyer' ? 'Comprador' : ($client->client_type === 'tenant' ? 'Inquilino' : 'Ambos') }}
                    </span>
                    <span class="livenza-profile-badge is-active">
                        {{ $client->formatted_document ?: 'Sin documento' }}
                    </span>
                </div>
            </div>

            <div class="livenza-profile-grid">
                <div>
                    <h3 class="livenza-profile-section-title">Datos Personales</h3>
                    <div class="livenza-profile-stack">
                        <div>
                            <p class="livenza-profile-label">Nombre completo</p>
                            <p class="livenza-profile-value">{{ $client->name }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Correo electrónico</p>
                            <p class="livenza-profile-value">{{ $client->email ?: 'No registrado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Teléfono</p>
                            <p class="livenza-profile-value">{{ $client->phone }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Dirección</p>
                            <p class="livenza-profile-value">{{ $client->address ?: 'No registrada' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="livenza-profile-section-title">Identificación y Gestión</h3>
                    <div class="livenza-profile-stack">
                        <div>
                            <p class="livenza-profile-label">Tipo de persona</p>
                            <p class="livenza-profile-value">{{ $client->id_type ? ucfirst($client->id_type) : 'No registrado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Documento</p>
                            <p class="livenza-profile-value">{{ $client->formatted_document ?: 'No registrado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Agente responsable</p>
                            <p class="livenza-profile-value">{{ $client->agent?->name ?: 'No asignado' }}</p>
                        </div>
                        <div>
                            <p class="livenza-profile-label">Registrado</p>
                            <p class="livenza-profile-value">{{ $client->created_at?->format('d/m/Y H:i') ?: 'Sin fecha' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($client->notes)
                <div class="livenza-profile-note" style="margin-top: 1.5rem;">
                    <div class="livenza-profile-note-icon">
                        <i class="fa-solid fa-note-sticky"></i>
                    </div>
                    <div>
                        <p class="livenza-profile-note-title">Notas del cliente</p>
                        <p class="livenza-profile-note-text">{{ $client->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="livenza-table-card">
        <div class="livenza-profile-body">
            <h3 class="livenza-profile-section-title">Transacciones Relacionadas</h3>

            @if($client->transactions->isEmpty())
                <p class="livenza-profile-note-text">Este cliente todavía no tiene transacciones registradas.</p>
            @else
                <div class="livenza-table-scroll">
                    <table class="livenza-table livenza-clients-table">
                        <thead>
                            <tr>
                                <th>Propiedad</th>
                                <th>Tipo</th>
                                <th>Monto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($client->transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->property?->title ?: 'Propiedad no disponible' }}</td>
                                    <td>{{ $transaction->transaction_type === 'sale' ? 'Venta' : 'Alquiler' }}</td>
                                    <td>${{ number_format($transaction->amount, 2, ',', '.') }}</td>
                                    <td>{{ ucfirst($transaction->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection